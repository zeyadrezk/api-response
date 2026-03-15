<?php

use Zeyadrezk\ApiResponse\ApiResponse;

it('returns a success response', function () {
    $response = ApiResponse::success(['id' => 1], 'User created');
    $data = $response->getData(true);

    expect($response->getStatusCode())->toBe(200)
        ->and($data['status'])->toBeTrue()
        ->and($data['status_code'])->toBe(200)
        ->and($data['message'])->toBe('User created')
        ->and($data['data'])->toBe(['id' => 1]);
});

it('returns a success response with default values', function () {
    $response = ApiResponse::success();
    $data = $response->getData(true);

    expect($response->getStatusCode())->toBe(200)
        ->and($data['status'])->toBeTrue()
        ->and($data['message'])->toBeNull()
        ->and($data['data'])->toBe([]);
});

it('returns a success response with meta', function () {
    $response = ApiResponse::success(['id' => 1], 'OK', 200, ['version' => '1.0']);
    $data = $response->getData(true);

    expect($data['meta'])->toBe(['version' => '1.0']);
});

it('excludes meta key when meta is null', function () {
    $response = ApiResponse::success(['id' => 1]);
    $data = $response->getData(true);

    expect($data)->not->toHaveKey('meta');
});

it('returns a success response with custom status code', function () {
    $response = ApiResponse::success(['id' => 1], 'Created', 201);
    $data = $response->getData(true);

    expect($response->getStatusCode())->toBe(201)
        ->and($data['status_code'])->toBe(201);
});

// --- Error ---

it('returns an error response', function () {
    $response = ApiResponse::error('Something went wrong', 500);
    $data = $response->getData(true);

    expect($response->getStatusCode())->toBe(500)
        ->and($data['status'])->toBeFalse()
        ->and($data['status_code'])->toBe(500)
        ->and($data['message'])->toBe('Something went wrong');
});

it('returns a 404 error response', function () {
    $response = ApiResponse::error('Not found', 404);
    $data = $response->getData(true);

    expect($response->getStatusCode())->toBe(404)
        ->and($data['status'])->toBeFalse()
        ->and($data)->not->toHaveKey('errors');
});

// --- Validation Error ---

it('returns a validation error response', function () {
    $errors = ['email' => ['The email field is required.']];
    $response = ApiResponse::validationError($errors);
    $data = $response->getData(true);

    expect($response->getStatusCode())->toBe(422)
        ->and($data['status'])->toBeFalse()
        ->and($data['status_code'])->toBe(422)
        ->and($data['message'])->toBe('Validation failed')
        ->and($data['errors'])->toBe($errors);
});

it('returns a validation error with custom message', function () {
    $response = ApiResponse::validationError(['name' => ['Required']], 'Invalid input');
    $data = $response->getData(true);

    expect($data['message'])->toBe('Invalid input');
});

// --- Config Keys ---

it('uses custom config keys', function () {
    config()->set('api-response.keys.status', 'ok');
    config()->set('api-response.keys.status_code', 'code');
    config()->set('api-response.keys.message', 'msg');
    config()->set('api-response.keys.data', 'result');

    $response = ApiResponse::success(['id' => 1], 'Done');
    $data = $response->getData(true);

    expect($data)->toHaveKey('ok', true)
        ->and($data)->toHaveKey('code', 200)
        ->and($data)->toHaveKey('msg', 'Done')
        ->and($data)->toHaveKey('result', ['id' => 1]);
});
