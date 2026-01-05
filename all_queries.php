<?php
require_once 'config/database.php';
require_once 'includes/auth-check.php';
require_once 'includes/pihole-api.php';

// Get current page from URL parameter, default to page 1
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$perPage = 50; // Number of queries per page

// Get all queries with pagination
$queries = getAllQueriesWithPagination($page, $perPage);

// Display them with pagination controls
echo displayQueriesWithPagination($queries);
?>