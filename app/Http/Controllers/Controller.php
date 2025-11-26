<?php

namespace App\Http\Controllers;

/**
 * @OA\Info(title="User Boilerplate API", version="0.1")
 * @OA\SecurityScheme(
 *  securityScheme="bearerAuth",
 *  type="http",
 *  scheme="bearer",
 *  bearerFormat="JWT",
 *  description="Enter your bearer token in the format **Bearer &lt;token&gt;**"
 * )
 */

abstract class Controller
{

}
