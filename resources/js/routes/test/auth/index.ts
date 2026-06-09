import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\MiddlewareTestController::index
 * @see app/Http/Controllers/MiddlewareTestController.php:10
 * @route '/test/auth-test'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/test/auth-test',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\MiddlewareTestController::index
 * @see app/Http/Controllers/MiddlewareTestController.php:10
 * @route '/test/auth-test'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\MiddlewareTestController::index
 * @see app/Http/Controllers/MiddlewareTestController.php:10
 * @route '/test/auth-test'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\MiddlewareTestController::index
 * @see app/Http/Controllers/MiddlewareTestController.php:10
 * @route '/test/auth-test'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\MiddlewareTestController::index
 * @see app/Http/Controllers/MiddlewareTestController.php:10
 * @route '/test/auth-test'
 */
    const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\MiddlewareTestController::index
 * @see app/Http/Controllers/MiddlewareTestController.php:10
 * @route '/test/auth-test'
 */
        indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\MiddlewareTestController::index
 * @see app/Http/Controllers/MiddlewareTestController.php:10
 * @route '/test/auth-test'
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
const auth = {
    index: Object.assign(index, index),
}

export default auth