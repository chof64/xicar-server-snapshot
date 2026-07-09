import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../wayfinder'
import auth from './auth'
import driver from './driver'
import admin from './admin'
import customer from './customer'
/**
* @see \App\Http\Controllers\MiddlewareTestController::login
 * @see app/Http/Controllers/MiddlewareTestController.php:30
 * @route '/test/login'
 */
export const login = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: login.url(options),
    method: 'get',
})

login.definition = {
    methods: ["get","head"],
    url: '/test/login',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\MiddlewareTestController::login
 * @see app/Http/Controllers/MiddlewareTestController.php:30
 * @route '/test/login'
 */
login.url = (options?: RouteQueryOptions) => {
    return login.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\MiddlewareTestController::login
 * @see app/Http/Controllers/MiddlewareTestController.php:30
 * @route '/test/login'
 */
login.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: login.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\MiddlewareTestController::login
 * @see app/Http/Controllers/MiddlewareTestController.php:30
 * @route '/test/login'
 */
login.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: login.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\MiddlewareTestController::login
 * @see app/Http/Controllers/MiddlewareTestController.php:30
 * @route '/test/login'
 */
    const loginForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: login.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\MiddlewareTestController::login
 * @see app/Http/Controllers/MiddlewareTestController.php:30
 * @route '/test/login'
 */
        loginForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: login.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\MiddlewareTestController::login
 * @see app/Http/Controllers/MiddlewareTestController.php:30
 * @route '/test/login'
 */
        loginForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: login.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    login.form = loginForm
const test = {
    login: Object.assign(login, login),
auth: Object.assign(auth, auth),
driver: Object.assign(driver, driver),
admin: Object.assign(admin, admin),
customer: Object.assign(customer, customer),
}

export default test