<?php

namespace App\Http\Controllers;

use OpenApi\Attributes as OA;

#[OA\Info(
    title: 'UTP TIS - Ecommerce API',
    version: '1.0.0',
    description: 'Backend API ecommerce sederhana menggunakan Laravel dengan mock data JSON.',
    contact: new OA\Contact(
        name: 'I Gusti Ngurah Anantawijaya Mahardika',
        email: '245150700111027@student.ub.ac.id'
    )
)]
#[OA\Server(
    url: '/api',
    description: 'Local Development Server'
)]
class OpenApiInfo
{
}
