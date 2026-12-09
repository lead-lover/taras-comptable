#!/usr/bin/env python3
import json
import os
import random
from collections import defaultdict
from datetime import date, datetime, time, timedelta
from typing import Any, Dict, List

from bson import ObjectId
from faker import Faker
from pymongo import MongoClient


SEED = 42
DAYS_WINDOW = 14

N_POINTS = 4
N_CATALOG_ITEMS = 8
N_CLIENTS = 6
N_SALES = 80
N_ACCESS_EVENTS = 400

OPENING_HOUR = 9
CLOSING_HOUR = 20

random.seed(SEED)
fake = Faker("fr_FR")
Faker.seed(SEED)

NOW = datetime.now().replace(microsecond=0)
TODAY = NOW.date()
DATE_FMT = "%Y-%m-%d %H:%M:%S"


VAT_RATES = {
    "TVA_200": 20.0,
    "TVA_100": 10.0,
    "TVA_055": 5.5,
}

PRODUCT_NAMES = [
    "Souvenir Mug", "Park Map", "Plush Toy", "Snack Box", "Water Bottle",
    "Cap", "T-shirt", "Photo Print", "Ice Cream", "Sandwich", "Keychain",
    "Postcard Set",
]
PRODUCT_TAGS = [
    "new", "bestseller", "eco", "kids", "family", "limited", "seasonal",
    "local", "premium", "gift",
]
TICKET_TYPES = ["adult", "child", "family"]
REWARDS = ["Pass", "Badge", "Voucher", "Crate", "Pack"]


def generate_object_id() -> str:
    return "%024x" % random.getrandbits(96)


def fmt(dt: datetime) -> str:
    return dt.strftime(DATE_FMT)


def random_datetime_between(start: datetime, end: datetime) -> datetime:
    seconds = int((end - start).total_seconds())
    return start + timedelta(seconds=random.randint(0, max(seconds, 0)))


def random_opening_time(day: date) -> datetime:
    start = datetime.combine(day, time(OPENING_HOUR))
    end = min(datetime.combine(day, time(CLOSING_HOUR)), NOW)
    if end <= start:
        return random_opening_time(day - timedelta(days=1))
    return random_datetime_between(start, end)


def random_window_day() -> date:
    return TODAY - timedelta(days=random.randint(0, DAYS_WINDOW - 1))


def cents_to_euros(cents: int) -> float:
    return round(cents / 100, 2)


def generate_points() -> List[Dict[str, Any]]:
    result = []
    for i in range(N_POINTS):
        result.append({
            "_id": generate_object_id(),
            "name": fake.city(),
            "is_active": True if i == 0 else random.random() < 0.75,
            "opened_at": fmt(random_datetime_between(
                NOW - timedelta(days=3 * 365), NOW - timedelta(days=365))),
            "max_capacity": random.randint(10, 200),
            "location": {
                "building": f"Building {random.choice('ABCDE')}",
                "floor": random.randint(1, 10),
                "zone": fake.bothify(text="?##", letters="ABCDE"),
            },
        })
    return result


def assign_devices(points: List[Dict[str, Any]]) -> Dict[str, Dict[str, List[str]]]:
    devices: Dict[str, Dict[str, List[str]]] = {}
    counter = 100
    for p in points:
        cams, turns = [], []
        for _ in range(1):
            cams.append(f"D-{counter}")
            counter += 1
        for _ in range(random.randint(1, 3)):
            turns.append(f"D-{counter}")
            counter += 1
        devices[p["_id"]] = {"camera": cams, "turnstile": turns}
    return devices


def generate_catalog_items(points) -> List[Dict[str, Any]]:
    active_ids = [p["_id"] for p in points if p["is_active"]]
    names = random.sample(PRODUCT_NAMES, N_CATALOG_ITEMS)
    result = []
    for i, name in enumerate(names):
        result.append({
            "_id": generate_object_id(),
            "title": name,
            "is_available": True if i == 0 else random.random() < 0.8,
            "point_ids": random.sample(active_ids, random.randint(1, len(active_ids))),
            "updated_at": fmt(random_datetime_between(
                NOW - timedelta(days=60), NOW - timedelta(days=DAYS_WINDOW))),
            "tags": random.sample(PRODUCT_TAGS, random.randint(2, 5)),
            "pricing": {
                "base_price": round(random.uniform(9.99, 99.99), 2),
                "discount_rate": random.choice([0, 0, 0, 5, 10]),
            },
        })
    for pid in active_ids:
        if not any(pid in c["point_ids"] and c["is_available"] for c in result):
            result[0]["point_ids"].append(pid)
    return result


def build_item_tax(catalog: List[Dict[str, Any]]) -> Dict[str, Dict[str, Any]]:
    tax = {}
    for item in catalog:
        exempt = random.random() < 0.1
        code = random.choice(list(VAT_RATES))
        tax[item["_id"]] = {
            "is_tax_exempt": exempt,
            "applied_rates": [] if exempt else [
                {"tax_code": code, "percentage": VAT_RATES[code]}
            ],
        }
    return tax


def unit_price_cents(item: Dict[str, Any]) -> int:
    p = item["pricing"]
    return round(p["base_price"] * (1 - p["discount_rate"] / 100) * 100)


def generate_sales(points, catalog, item_tax, clients) -> List[Dict[str, Any]]:
    active_points = [p for p in points if p["is_active"]]

    drafts = []
    for _ in range(N_SALES):
        client = random.choice(clients) if random.random() < 0.6 else None
        if client and random.random() < 0.8:
            point = next(p for p in active_points if p["_id"] == client["home_point_id"])
        else:
            point = random.choice(active_points)
        sellable = [c for c in catalog if c["is_available"] and point["_id"] in c["point_ids"]]
        created = random_opening_time(random_window_day())
        lines = []
        total = 0
        for item in random.sample(sellable, random.randint(1, min(4, len(sellable)))):
            qty = random.randint(1, 5)
            price = unit_price_cents(item)
            tax = item_tax[item["_id"]]
            rate = sum(r["percentage"] for r in tax["applied_rates"])
            total += round(qty * price * (1 + rate / 100))
            lines.append({
                "item_id": item["_id"],
                "label": item["title"],
                "quantity": qty,
                "unit_price_cents": price,
                "tax_details": json.loads(json.dumps(tax)),
            })
        drafts.append((created, point, client, lines, total))

    drafts.sort(key=lambda d: d[0])
    result = []
    for seq, (created, point, client, lines, total) in enumerate(drafts, start=1):
        result.append({
            "_id": generate_object_id(),
            "receipt_number": f"R-{created:%Y%m%d}-{seq:06d}",
            "is_online": random.random() < 0.3,
            "created_at": fmt(created),
            "total_amount_cents": total,
            "point": {"point_id": point["_id"], "name": point["name"]},
            "client_id": client["_id"] if client else None,
            "items": lines,
        })
    return result


def generate_access_events(points, devices, clients) -> List[Dict[str, Any]]:
    active_points = [p for p in points if p["is_active"]]
    result = []
    for _ in range(N_ACCESS_EVENTS):
        point = random.choice(active_points)
        source = random.choices(["turnstile", "camera"], weights=[3, 1])[0]
        if source == "turnstile":
            ticket = random.choices(TICKET_TYPES, weights=[5, 3, 2])[0]
            is_child = ticket == "child"
            confidence = 1.0
            is_valid = random.random() < 0.95
            client = random.choice(clients) if random.random() < 0.3 else None
            if client:
                point = next(p for p in active_points if p["_id"] == client["home_point_id"])
                ticket = random.choice(["adult", "family"])
                is_child = False
        else:
            client = None
            confidence = round(random.uniform(0.5, 1.0), 4)
            is_child = random.random() < 0.35
            ticket = "child" if is_child else "adult"
            is_valid = confidence >= 0.7
        result.append({
            "_id": generate_object_id(),
            "source_type": source,
            "device_id": random.choice(devices[point["_id"]][source]),
            "point_id": point["_id"],
            "scanned_at": fmt(random_opening_time(random_window_day())),
            "is_valid_entry": is_valid,
            "client_id": client["_id"] if client else None,
            "metrics": {
                "ticket_type": ticket,
                "is_a_child": is_child,
                "confidence_score": confidence,
            },
        })
    result.sort(key=lambda e: e["scanned_at"])
    return result


def generate_daily_comptable_reports(points, sales, events) -> List[Dict[str, Any]]:
    active_points = [p for p in points if p["is_active"]]
    revenue = defaultdict(int)
    turnstile = defaultdict(lambda: defaultdict(int))
    cam_children = defaultdict(int)

    for s in sales:
        revenue[(s["created_at"][:10], s["point"]["point_id"])] += s["total_amount_cents"]
    for e in events:
        if not e["is_valid_entry"]:
            continue
        key = (e["scanned_at"][:10], e["point_id"])
        if e["source_type"] == "turnstile":
            turnstile[key][e["metrics"]["ticket_type"]] += 1
        elif e["metrics"]["is_a_child"]:
            cam_children[key] += 1

    accountants = [fake.name() for _ in range(3)]
    result = []
    for offset in range(DAYS_WINDOW - 1, -1, -1):
        day = TODAY - timedelta(days=offset)
        day_s = day.isoformat()
        departments = []
        for p in active_points:
            key = (day_s, p["_id"])
            departments.append({
                "point_id": p["_id"],
                "department_name": p["name"],
                "revenue": cents_to_euros(revenue[key]),
                "traffic_breakdown": {
                    "camera_child_count": cam_children[key],
                    "turnstile_stats": [
                        {"ticket_type": t, "entries_count": turnstile[key][t]}
                        for t in TICKET_TYPES
                    ],
                },
            })
        gen_at = min(datetime.combine(day, time(CLOSING_HOUR, 30)), NOW)
        result.append({
            "_id": generate_object_id(),
            "report_date": fmt(gen_at),
            "is_validated": offset >= 2,
            "generated_by": random.choice(accountants),
            "global_revenue": cents_to_euros(
                sum(revenue[(day_s, p["_id"])] for p in active_points)),
            "departments": departments,
        })
    return result


def generate_clients(points) -> List[Dict[str, Any]]:
    active_ids = [p["_id"] for p in points if p["is_active"]]
    result = []
    for _ in range(N_CLIENTS):
        home = random.choice(active_ids)
        rewards = [
            {
                "reward_name": random.choice(REWARDS),
                "point_id": random.choice([home, random.choice(active_ids)]),
                "claimed_at": fmt(random_datetime_between(
                    NOW - timedelta(days=180), NOW)),
            }
            for _ in range(random.randint(0, 3))
        ]
        rewards.sort(key=lambda r: r["claimed_at"], reverse=True)
        result.append({
            "_id": generate_object_id(),
            "first_name": fake.first_name(),
            "last_name": fake.last_name(),
            "birth_date": fake.date_of_birth(minimum_age=18, maximum_age=80).isoformat(),
            "home_point_id": home,
            "is_vip": False,
            "total_spent": round(random.uniform(50, 1500), 2),
            "loyalty_card": {
                "card_number": fake.numerify(text="LC-####-####-####"),
                "points_balance": 0,
                "recent_rewards": rewards,
            },
            "last_sale_id": None,
        })
    return result


def apply_sales_to_clients(clients, sales) -> None:
    by_id = {c["_id"]: c for c in clients}
    for s in sales:
        c = by_id.get(s["client_id"])
        if c:
            c["total_spent"] = round(c["total_spent"] + s["total_amount_cents"] / 100, 2)
            c["last_sale_id"] = s["_id"]
    for c in clients:
        c["is_vip"] = c["total_spent"] >= 1000
        c["loyalty_card"]["points_balance"] = random.randint(0, int(c["total_spent"] // 10))


points = generate_points()
devices = assign_devices(points)
clients = generate_clients(points)
catalog = generate_catalog_items(points)
item_tax = build_item_tax(catalog)
sales = generate_sales(points, catalog, item_tax, clients)
apply_sales_to_clients(clients, sales)
events = generate_access_events(points, devices, clients)
reports = generate_daily_comptable_reports(points, sales, events)

def to_bson(value, key=""):
    if isinstance(value, dict):
        return {k: to_bson(v, k) for k, v in value.items()}
    if isinstance(value, list):
        return [to_bson(v, key) for v in value]
    if key == "_id":
        return ObjectId(value)
    if key == "birth_date":
        return datetime.strptime(value, "%Y-%m-%d")
    if key.endswith("_at") or key == "report_date":
        return datetime.strptime(value, DATE_FMT)
    return value


collections = {
    "Points": points,
    "Catalog_items": catalog,
    "Sales": sales,
    "AccessEvent": events,
    "DailyComptableReports": reports,
    "Clients": clients,
}
db = MongoClient(os.environ["MONGO_URI"])["TarasComptableDB"]
for name, data in collections.items():
    db.drop_collection(name)
    db[name].insert_many([to_bson(d) for d in data])

print("Seeded:", ", ".join(f"{n} ({len(d)})" for n, d in collections.items()))
