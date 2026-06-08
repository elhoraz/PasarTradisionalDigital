<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Upload extends BaseController
{
    /**
     * Serve uploaded files from writable/uploads
     */
    public function serve($folder = '', $filename = '')
    {
        $path = WRITEPATH . 'uploads/' . $folder . '/' . $filename;

        if (!file_exists($path)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $mime = mime_content_type($path);
        
        return $this->response
                    ->setHeader('Content-Type', $mime)
                    ->setHeader('Cache-Control', 'public, max-age=86400')
                    ->setBody(file_get_contents($path));
    }
}
