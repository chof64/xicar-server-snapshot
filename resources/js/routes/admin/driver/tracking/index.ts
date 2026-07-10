import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\DriverRegistrationsController::data
* @see app/Http/Controllers/DriverRegistrationsController.php:419
* @route '/admin/driver/tracking/data'
*/
export const data = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: data.url(options),
    method: 'get',
})

data.definition = {
    methods: ["get","head"],
    url: '/admin/driver/tracking/data',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\DriverRegistrationsController::data
* @see app/Http/Controllers/DriverRegistrationsController.php:419
* @route '/admin/driver/tracking/data'
*/
data.url = (options?: RouteQueryOptions) => {
    return data.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverRegistrationsController::data
* @see app/Http/Controllers/DriverRegistrationsController.php:419
* @route '/admin/driver/tracking/data'
*/
data.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: data.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\DriverRegistrationsController::data
* @see app/Http/Controllers/DriverRegistrationsController.php:419
* @route '/admin/driver/tracking/data'
*/
data.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: data.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\DriverRegistrationsController::data
* @see app/Http/Controllers/DriverRegistrationsController.php:419
* @route '/admin/driver/tracking/data'
*/
const dataForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: data.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\DriverRegistrationsController::data
* @see app/Http/Controllers/DriverRegistrationsController.php:419
* @route '/admin/driver/tracking/data'
*/
dataForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: data.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\DriverRegistrationsController::data
* @see app/Http/Controllers/DriverRegistrationsController.php:419
* @route '/admin/driver/tracking/data'
*/
dataForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: data.url({
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

data.form = dataForm

const tracking = {
    data: Object.assign(data, data),
}

export default tracking