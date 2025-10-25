<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require 'simple_html_dom.php';

define('SCRAPER_API_KEY', '2dd42f8d2803882b7188a043a93eefcf');
define('PRODUCT_COUNT', 5);

function flipkart_results($url) {
    $scraper_url = "http://api.scraperapi.com?api_key=".SCRAPER_API_KEY."&url=".urlencode($url);
    $html = file_get_contents($scraper_url);

    $returns = [
        "products"  => [],
        "url"       => $url
    ];
    
    if ($html === FALSE) return $returns;
    
    $dom = new DOMDocument();
    libxml_use_internal_errors(true);
    $dom->loadHTML($html);
    libxml_clear_errors();

    $xpath = new DOMXPath($dom);

    $titles = $xpath->query('//div[contains(@class, "IRpwTa") or contains(@class, "s1Q9rs") or contains(@class, "KzDlHZ")]');
    $prices = $xpath->query('//div[contains(@class, "_30jeq3") or contains(@class, "Nx9bqj _4b5DiR")]');
    $links = $xpath->query('//a[contains(@class, "IRpwTa") or contains(@class, "s1Q9rs") or contains(@class, "CGtC98")]');

    for ($i = 0; $i < $titles->length; $i++) {
        $title = $titles->item($i)->nodeValue ?? "N/A";
        $price = $prices->item($i)->nodeValue ?? "N/A";
        $link = $links->item($i)->getAttribute("href") ?? "#";

        $returns['products'][] = [
            "title" => $title,
            "price" => $price,
            "url" => "https://www.flipkart.com" . $link
        ];
    }
    return array_filter($returns);
}

function amazon_results($url) {
    $scraper_url = "http://api.scraperapi.com?api_key=".SCRAPER_API_KEY."&url=".urlencode($url);
    $html = file_get_contents($scraper_url);

    $returns = [
        "products"  => [],
        "url"       => $url
    ];
    
    if ($html === FALSE) return $returns;
    
    $dom = new DOMDocument();
    libxml_use_internal_errors(true);
    $dom->loadHTML($html);
    libxml_clear_errors();

    $xpath = new DOMXPath($dom);

    $titles = $xpath->query('//h2[contains(@class, "a-size-medium") and contains(@class, "a-spacing-none") and contains(@class, "a-color-base") and contains(@class, "a-text-normal")]');
    $prices = $xpath->query('//span[contains(@class, "a-price-whole")]');
    $links = $xpath->query('//a[contains(@class, "a-link-normal") and contains(@class, "s-no-outline")]');

    for ($i = 0; $i < $titles->length; $i++) {
        $title = $titles->item($i)->nodeValue ?? "N/A";
        $price = $prices->item($i)->nodeValue ?? "N/A";
        $link = @$links->item($i) ? $links->item($i)->getAttribute("href") : "#";

        $returns['products'][] = [
            "title" => strip_tags(trim($title)),
            "price" => strip_tags(trim($price)),
            "url" => "https://www.amazon.in" . strip_tags(trim($link))
        ];
    }
    return array_filter($returns);
}

function snapdeal_results($url) {
    $scraper_url = "http://api.scraperapi.com?api_key=".SCRAPER_API_KEY."&url=".urlencode($url);
    $html = file_get_contents($scraper_url);

    $returns = [
        "products"  => [],
        "url"       => $url
    ];
    
    if ($html === FALSE) return $returns;
    
    $dom = new DOMDocument();
    libxml_use_internal_errors(true);
    $dom->loadHTML($html);
    libxml_clear_errors();

    $xpath = new DOMXPath($dom);

    $titles = $xpath->query('//p[contains(@class, "product-title")]');
    $prices = $xpath->query('//span[contains(@class, "product-price")]');
    $links = $xpath->query('//a[contains(@class, "dp-widget-link") and contains(@href, "https://www.snapdeal.com/product/")]');

    for ($i = 0; $i < $titles->length; $i++) {
        $title = $titles->item($i)->nodeValue ?? "N/A";
        $price = $prices->item($i)->nodeValue ?? "N/A";
        $link = $links->item($i)->getAttribute("href") ?? "#";

        $returns['products'][] = [
            "title" => trim($title),
            "price" => trim($price),
            "url" => $link
        ];
    }
    return array_filter($returns);
}
?>