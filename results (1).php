<?php
require 'functions.php';

$pageTitle = "Results";
$content = 'results-content.php';

if ($_POST) {
    $search_query = $_POST['searchtext'] ?? '';
    $flipkart_results = $search_query ? flipkart_results("https://www.flipkart.com/search?q=" . urlencode($search_query)) : [];
    $amazon_results = $search_query ? amazon_results("https://www.amazon.in/s?k=" . urlencode($search_query)) : [];
    $snapdeal_results = $search_query ? snapdeal_results("https://www.snapdeal.com/search?keyword=" . urlencode($search_query)) : [];
}

include 'layout.php';
?>