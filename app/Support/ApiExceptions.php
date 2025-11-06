<?php
# edit by  youssef elfishawy  31/1/2025  => add new exception for change the response in the app in maintenance

namespace App\Support;


use Google\Rpc\Context\AttributeContext\Response;
use GuzzleHttp\Exception\ServerException;
use Illuminate\Auth\AuthenticationException;
use Mockery\Exception\BadMethodCallException;
use Kreait\Firebase\Exception\Auth\UserNotFound;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Contracts\Container\BindingResolutionException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\ServiceUnavailableHttpException;
use Symfony\Component\Routing\Exception\RouteNotFoundException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;

class ApiExceptions
{

    public static function apiException($e)
    {
        if ($e instanceof NotFoundHttpException) {
            return (new APIResponse())->setMessage(___('not_found'))
                ->setErrors([
//                    'error' => $e->getMessage()
                ])
                ->setStatusNotFound()
                ->build();
        }
        if ($e instanceof ServiceUnavailableHttpException) {
            return (new APIResponse())->setMessage(___('server_error'))
                ->setStatusServerError()
                ->build();
        }
        if ($e instanceof BindingResolutionException) {
            return (new APIResponse())->setMessage(___('server_error'))
                ->setErrors([
                    'error' => $e->getMessage()
                ])->setStatusServerError()
                ->build();
        }

        if ($e instanceof ModelNotFoundException) {
            $message = array_reverse(explode('\\', $e->getMessage()));
            $message = explode(']', $message[0]);
            return (new APIResponse())->setMessage(___('This :MODEL not found', ['MODEL' => $message[0]]))
                ->setStatusNotFound()
                ->build();
        }

        if ($e instanceof MethodNotAllowedHttpException) {
            return (new APIResponse())->setMessage(___('not_allowed_method'))
                ->setErrors([
                    'method' => ___('This Method Not Allowed Here')
                ])
                ->setStatusNotAllowed()
                ->build();
        }

        if ($e instanceof RouteNotFoundException) {
            return (new APIResponse())->setMessage(___('not_found_route'))
                ->setErrors([
                    'url' => ___('This route not found')
                ])
                ->setStatusNotFound()
                ->build();
        }

        if ($e instanceof AuthenticationException) {
            if ($e instanceof \Illuminate\Auth\AuthenticationException) {
                return (new APIResponse())->setMessage(___('unauthenticated'))
                    ->setStatusUnauthorized()
                    ->build();
            }
        }

        if ($e instanceof AccessDeniedHttpException) {
            return (new APIResponse())
                ->setMessage(___('this_action_is_unauthorized'))
                // ->setErrors($e->errors())
                ->setStatusAccessDenied()
                ->build();
        }

        if ($e instanceof BadMethodCallException) {
            return (new APIResponse())
                ->setMessage(___('not_allowed_method'))
                // ->setErrors($e->errors())
                ->setStatusAccessDenied()
                ->build();
        }
        if ($e instanceof \Illuminate\Validation\ValidationException) {
            return (new APIResponse())->setMessage(___('missing_data'))
                ->setErrors($e->errors())
                ->setStatus(422)
                ->build();
        }


        if ($e instanceof HttpException) {
            return (new APIResponse())->setMessage(___('service_unavailable'))
                ->setErrors([
                    'error' => ___('service_unavailable')
                ])
                ->setStatus(\Illuminate\Http\Response::HTTP_SERVICE_UNAVAILABLE)
                ->build();
        }
        if ($e instanceof \JsonException) {
            return (new APIResponse())->setMessage($e->getMessage())
                ->setStatus(400)
                ->build();
        }

    }
}
