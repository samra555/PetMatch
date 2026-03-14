<?php

declare(strict_types=1);

namespace App\Shared\Presentation\Middleware;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Event\RequestEvent;

final class JsonRequestMiddleware
{
    public function onKernelRequest(RequestEvent $event): void
    {
        $request = $event->getRequest();
        if ($request->getContentTypeFormat() === 'json' && $request->getContent()) {
            $data = json_decode($request->getContent(), true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $request->request->replace(is_array($data) ? $data : []);
            }
        }
    }
}

