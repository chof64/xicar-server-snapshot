import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\MiddlewareTestController::index
 * @see app/Http/Controllers/MiddlewareTestController.php:15
 * @route '/test/driver/driver-test'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/test/driver/driver-test',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\MiddlewareTestController::index
 * @see app/Http/Controllers/MiddlewareTestController.php:15
 * @route '/test/driver/driver-test'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\MiddlewareTestController::index
 * @see app/Http/Controllers/MiddlewareTestController.php:15
 * @route '/test/driver/driver-test'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\MiddlewareTestController::index
 * @see app/Http/Controllers/MiddlewareTestController.php:15
 * @route '/test/driver/driver-test'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\MiddlewareTestController::index
 * @see app/Http/Controllers/MiddlewareTestController.php:15
 * @route '/test/driver/driver-test'
 */
    const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\MiddlewareTestController::index
 * @see app/Http/Controllers/MiddlewareTestController.php:15
 * @route '/test/driver/driver-test'
 */
        indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\MiddlewareTestController::index
 * @see app/Http/Controllers/MiddlewareTestController.php:15
 * @route '/test/driver/driver-test'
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
const driver = {
    index: Object.assign(index, index),
}

export default driver