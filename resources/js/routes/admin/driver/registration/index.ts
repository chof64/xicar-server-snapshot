import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\DriverRegistrationsController::index
 * @see app/Http/Controllers/DriverRegistrationsController.php:12
 * @route '/admin/driver/registration'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/admin/driver/registration',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\DriverRegistrationsController::index
 * @see app/Http/Controllers/DriverRegistrationsController.php:12
 * @route '/admin/driver/registration'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverRegistrationsController::index
 * @see app/Http/Controllers/DriverRegistrationsController.php:12
 * @route '/admin/driver/registration'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\DriverRegistrationsController::index
 * @see app/Http/Controllers/DriverRegistrationsController.php:12
 * @route '/admin/driver/registration'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\DriverRegistrationsController::index
 * @see app/Http/Controllers/DriverRegistrationsController.php:12
 * @route '/admin/driver/registration'
 */
    const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\DriverRegistrationsController::index
 * @see app/Http/Controllers/DriverRegistrationsController.php:12
 * @route '/admin/driver/registration'
 */
        indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\DriverRegistrationsController::index
 * @see app/Http/Controllers/DriverRegistrationsController.php:12
 * @route '/admin/driver/registration'
 */
        indexForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    index.form = indexForm
/**
* @see \App\Http\Controllers\DriverRegistrationsController::show
 * @see app/Http/Controllers/DriverRegistrationsController.php:44
 * @route '/admin/driver/registration/show'
 */
export const show = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/admin/driver/registration/show',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\DriverRegistrationsController::show
 * @see app/Http/Controllers/DriverRegistrationsController.php:44
 * @route '/admin/driver/registration/show'
 */
show.url = (options?: RouteQueryOptions) => {
    return show.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverRegistrationsController::show
 * @see app/Http/Controllers/DriverRegistrationsController.php:44
 * @route '/admin/driver/registration/show'
 */
show.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\DriverRegistrationsController::show
 * @see app/Http/Controllers/DriverRegistrationsController.php:44
 * @route '/admin/driver/registration/show'
 */
show.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\DriverRegistrationsController::show
 * @see app/Http/Controllers/DriverRegistrationsController.php:44
 * @route '/admin/driver/registration/show'
 */
    const showForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: show.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\DriverRegistrationsController::show
 * @see app/Http/Controllers/DriverRegistrationsController.php:44
 * @route '/admin/driver/registration/show'
 */
        showForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\DriverRegistrationsController::show
 * @see app/Http/Controllers/DriverRegistrationsController.php:44
 * @route '/admin/driver/registration/show'
 */
        showForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    show.form = showForm
const registration = {
    index: Object.assign(index, index),
show: Object.assign(show, show),
}

export default registration