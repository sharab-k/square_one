<?php

namespace App\Http\Controllers;

use App\Support\GraphicsGallery;

class PageController extends Controller
{
    public function index() {
        return view('welcome');
    }

    public function services() {
        return view('services');
    }

    public function ourwork(GraphicsGallery $gallery) {
        return view('ourwork', [
            'graphicTiles' => $gallery->tiles(),
            'graphicCategories' => $gallery->categories(),
        ]);
    }

    public function pricing() {
        return view('pricing');
    }

    public function whyus() {
        return view('whyus');
    }

    public function contact() {
        return view('contact');
    }

    public function enterprise() {
        return view('enterprise');
    }

    public function aiAutomation() {
        return view('services-ai-automation');
    }

    public function webDesign() {
        return view('services-web-design');
    }

    public function graphicDesign() {
        return view('services-graphic-design');
    }

    public function videoEditing() {
        $root = public_path('assets/video-editing');
        $videos = [];
        if (is_dir($root)) {
            $rii = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($root, \RecursiveDirectoryIterator::SKIP_DOTS));
            foreach ($rii as $file) {
                if (!$file->isFile()) continue;
                if (strtolower($file->getExtension()) !== 'mp4') continue;
                $rel = str_replace('\\', '/', substr($file->getPathname(), strlen($root) + 1));
                $parts = explode('/', $rel);
                $cat = 'commercial';
                $catLabel = 'Commercial & Ads';
                if (count($parts) > 1) {
                    $top = $parts[0];
                    if ($top === 'Reels') { $cat = 'reels'; $catLabel = 'Short-Form Reels'; }
                    elseif ($top === 'Blender Work') { $cat = 'blender'; $catLabel = '3D & Blender'; }
                    elseif (str_starts_with($top, 'Faceless')) { $cat = 'faceless'; $catLabel = 'Faceless & YouTube'; }
                    elseif (str_starts_with($top, 'Oogya')) { $cat = 'studio'; $catLabel = 'Studio Animation'; }
                }
                $encoded = implode('/', array_map('rawurlencode', $parts));
                $videos[] = [
                    'title' => pathinfo($file->getFilename(), PATHINFO_FILENAME),
                    'src' => asset('assets/video-editing/' . $encoded),
                    'category' => $cat,
                    'label' => $catLabel,
                ];
            }
        }
        return view('services-video-editing', compact('videos'));
    }

    public function appDevelopment() {
        return view('services-app-development');
    }

    public function marketing() {
        return view('services-marketing');
    }

    public function aiAutomationSystem() {
        return view('work-ai-automation');
    }

    public function aiLeadManagementSystem() {
        return view('work-ai-lead-management');
    }

    public function coreEngine() {
        return view('work-core-engine');
    }

    public function managementPortal() {
        return view('work-management-portal');
    }

    public function nexusflowBusinessManagement() {
        return view('work-nexusflow-management');
    }
}
