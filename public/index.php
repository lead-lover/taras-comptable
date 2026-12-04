<?php
foreach (["sales", "daily_comptable_reports", "access_events", "points", "clients", "catalog_items"] as $collection) {
    echo file_get_contents("./$collection.json", true);
}
