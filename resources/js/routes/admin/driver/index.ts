import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../wayfinder'
import registration from './registration'
import tracking6cfda0 from './tracking'
/**
* @see \App\Http\Controllers\DriverRegistrationsController::tracking
* @see app/Http/Controllers/DriverRegistrationsController.php:324
* @route '/admin/driver/tracking'
*/
export const tracking = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: tracking.url(options),
    method: 'get',
})

tracking.definition = {
    methods: ["get","head"],
    url: '/admin/driver/tracking',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\DriverRegistrationsController::tracking
* @see app/Http/Controllers/DriverRegistrationsController.php:324
* @route '/admin/driver/tracking'
*/
tracking.url = (options?: RouteQueryOptions) => {
    return tracking.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverRegistrationsController::tracking
* @see app/Http/Controllers/DriverRegistrationsController.php:324
* @route '/admin/driver/tracking'
*/
tracking.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: tracking.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\DriverRegistrationsController::tracking
* @see app/Http/Controllers/DriverRegistrationsController.php:324
* @route '/admin/driver/tracking'
*/
tracking.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: tracking.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\DriverRegistrationsController::tracking
* @see app/Http/Controllers/DriverRegistrationsController.php:324
* @route '/admin/driver/tracking'
*/
const trackingForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: tracking.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\DriverRegistrationsController::tracking
* @see app/Http/Controllers/DriverRegistrationsController.php:324
* @route '/admin/driver/tracking'
*/
trackingForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: tracking.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\DriverRegistrationsController::tracking
* @see app/Http/Controllers/DriverRegistrationsController.php:324
* @route '/admin/driver/tracking'
*/
trackingForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: tracking.url({
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

tracking.form = trackingForm

const driver = {
    registration: Object.assign(registration, registration),
    tracking: Object.assign(tracking, tracking6cfda0),
}

export default driver