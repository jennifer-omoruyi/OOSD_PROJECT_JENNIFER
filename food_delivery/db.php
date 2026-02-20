<?php
$db = new SQLite3('food_delivery.db');
$db->exec("PRAGMA foreign_keys = ON;");
?>