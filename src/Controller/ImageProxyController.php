<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ImageProxyController extends AbstractController
{
    #[Route('/proxy/image/{size}/{path}', name: 'proxy_image', requirements: ['size' => 'w500|original'])]
    public function proxyImage(string $size, string $path): Response
    {
        // Reconstruct the TMDB image URL
        $url = "https://image.tmdb.org/t/p/{$size}/{$path}.jpg";

        try {
            // Fetch the image from TMDB
            $imageData = @file_get_contents($url);
            
            if ($imageData === false) {
                // Return a placeholder if image not found
                return new Response('', 404);
            }

            // Return the image with proper headers to allow CORS
            return new Response($imageData, 200, [
                'Content-Type' => 'image/jpeg',
                'Cache-Control' => 'public, max-age=86400', // Cache for 24 hours
            ]);
        } catch (\Exception $e) {
            return new Response('', 500);
        }
    }
}
