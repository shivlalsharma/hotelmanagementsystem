<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\RoomType;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index()
    {
        $roomTypes = RoomType::all();
        
        $xml = '<?xml version="1.0" encoding="UTF-8"?>';
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
        
        // Static Pages
        $staticPages = ['home', 'rooms.index', 'about', 'gallery', 'contact', 'faq'];
        foreach ($staticPages as $page) {
            $xml .= '<url>';
            $xml .= '<loc>' . route($page) . '</loc>';
            $xml .= '<lastmod>' . now()->toAtomString() . '</lastmod>';
            $xml .= '<changefreq>weekly</changefreq>';
            $xml .= '<priority>0.8</priority>';
            $xml .= '</url>';
        }
        
        // Dynamic Room Pages
        foreach ($roomTypes as $type) {
            $xml .= '<url>';
            $xml .= '<loc>' . route('rooms.show', $type->slug) . '</loc>';
            $xml .= '<lastmod>' . $type->updated_at->toAtomString() . '</lastmod>';
            $xml .= '<changefreq>monthly</changefreq>';
            $xml .= '<priority>0.9</priority>';
            $xml .= '</url>';
        }
        
        $xml .= '</urlset>';
        
        return response($xml, 200)->header('Content-Type', 'application/xml');
    }
}
