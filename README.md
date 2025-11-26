# User Microservice Boilerplate

This is a simple microservice made in Laravel 12. The purpose of this microservice is handle users.
You need to add the rest of your logic.

## 1.Getting started

1. Configure your fauvorite database in config/database.php (Postgres, MySQL, Oracle DB, SQL Server, etc..)
2. Run pending migrations
3. Run composer install
4. We are going to make a Token: ``` php artisan jwt:secret ```

## 2.Documentation

This boilerplate comes with Swagger. If you want to alter the documentation remember to run:
```
php artisan l5-swagger:generate
```
## 3.routes

```
 GET|HEAD    api/documentation ............................................... l5-swagger.default.api › L5Swagger\Http › SwaggerController@api
  GET|HEAD   api/oauth2-callback ...................... l5-swagger.default.oauth2_callback › L5Swagger\Http › SwaggerController@oauth2Callback
  POST       api/v1/auth/login ................................................................................... Api\V1\AuthController@login
  POST       api/v1/auth/logout ................................................................................. Api\V1\AuthController@logout
  GET|HEAD   api/v1/auth/me ......................................................................................... Api\V1\AuthController@me
  POST       api/v1/auth/refresh ............................................................................... Api\V1\AuthController@refresh
  GET|HEAD   api/v1/auth/validate-token .................................................................. Api\V1\AuthController@validateToken
  GET|HEAD   docs .......................................................... l5-swagger.default.docs › L5Swagger\Http › SwaggerController@docs
  GET|HEAD   docs/asset/{asset} ..................................... l5-swagger.default.asset › L5Swagger\Http › SwaggerAssetController@index
  GET|HEAD   sanctum/csrf-cookie ........................................... sanctum.csrf-cookie › Laravel\Sanctum › CsrfCookieController@show
  GET|HEAD   storage/{path} .................................................................................................... storage.local
  GET|HEAD   up .............................................................................................................................. 
```

- In the Controller.php you can change the title with the name you like.