import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../../wayfinder'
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
/**
* @see \App\Http\Controllers\MiddlewareTestController::authIndex
 * @see app/Http/Controllers/MiddlewareTestController.php:10
 * @route '/test/auth-test'
 */
export const authIndex = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: authIndex.url(options),
    method: 'get',
})

authIndex.definition = {
    methods: ["get","head"],
    url: '/test/auth-test',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\MiddlewareTestController::authIndex
 * @see app/Http/Controllers/MiddlewareTestController.php:10
 * @route '/test/auth-test'
 */
authIndex.url = (options?: RouteQueryOptions) => {
    return authIndex.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\MiddlewareTestController::authIndex
 * @see app/Http/Controllers/MiddlewareTestController.php:10
 * @route '/test/auth-test'
 */
authIndex.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: authIndex.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\MiddlewareTestController::authIndex
 * @see app/Http/Controllers/MiddlewareTestController.php:10
 * @route '/test/auth-test'
 */
authIndex.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: authIndex.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\MiddlewareTestController::authIndex
 * @see app/Http/Controllers/MiddlewareTestController.php:10
 * @route '/test/auth-test'
 */
    const authIndexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: authIndex.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\MiddlewareTestController::authIndex
 * @see app/Http/Controllers/MiddlewareTestController.php:10
 * @route '/test/auth-test'
 */
        authIndexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: authIndex.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\MiddlewareTestController::authIndex
 * @see app/Http/Controllers/MiddlewareTestController.php:10
 * @route '/test/auth-test'
 */
        authIndexForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: authIndex.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    authIndex.form = authIndexForm
/**
* @see \App\Http\Controllers\MiddlewareTestController::dashboard
 * @see app/Http/Controllers/MiddlewareTestController.php:35
 * @route '/test/dashboard'
 */
export const dashboard = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: dashboard.url(options),
    method: 'get',
})

dashboard.definition = {
    methods: ["get","head"],
    url: '/test/dashboard',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\MiddlewareTestController::dashboard
 * @see app/Http/Controllers/MiddlewareTestController.php:35
 * @route '/test/dashboard'
 */
dashboard.url = (options?: RouteQueryOptions) => {
    return dashboard.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\MiddlewareTestController::dashboard
 * @see app/Http/Controllers/MiddlewareTestController.php:35
 * @route '/test/dashboard'
 */
dashboard.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: dashboard.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\MiddlewareTestController::dashboard
 * @see app/Http/Controllers/MiddlewareTestController.php:35
 * @route '/test/dashboard'
 */
dashboard.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: dashboard.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\MiddlewareTestController::dashboard
 * @see app/Http/Controllers/MiddlewareTestController.php:35
 * @route '/test/dashboard'
 */
    const dashboardForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: dashboard.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\MiddlewareTestController::dashboard
 * @see app/Http/Controllers/MiddlewareTestController.php:35
 * @route '/test/dashboard'
 */
        dashboardForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: dashboard.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\MiddlewareTestController::dashboard
 * @see app/Http/Controllers/MiddlewareTestController.php:35
 * @route '/test/dashboard'
 */
        dashboardForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: dashboard.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    dashboard.form = dashboardForm
/**
* @see \App\Http\Controllers\MiddlewareTestController::driverIndex
 * @see app/Http/Controllers/MiddlewareTestController.php:15
 * @route '/test/driver/driver-test'
 */
export const driverIndex = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: driverIndex.url(options),
    method: 'get',
})

driverIndex.definition = {
    methods: ["get","head"],
    url: '/test/driver/driver-test',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\MiddlewareTestController::driverIndex
 * @see app/Http/Controllers/MiddlewareTestController.php:15
 * @route '/test/driver/driver-test'
 */
driverIndex.url = (options?: RouteQueryOptions) => {
    return driverIndex.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\MiddlewareTestController::driverIndex
 * @see app/Http/Controllers/MiddlewareTestController.php:15
 * @route '/test/driver/driver-test'
 */
driverIndex.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: driverIndex.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\MiddlewareTestController::driverIndex
 * @see app/Http/Controllers/MiddlewareTestController.php:15
 * @route '/test/driver/driver-test'
 */
driverIndex.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: driverIndex.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\MiddlewareTestController::driverIndex
 * @see app/Http/Controllers/MiddlewareTestController.php:15
 * @route '/test/driver/driver-test'
 */
    const driverIndexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: driverIndex.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\MiddlewareTestController::driverIndex
 * @see app/Http/Controllers/MiddlewareTestController.php:15
 * @route '/test/driver/driver-test'
 */
        driverIndexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: driverIndex.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\MiddlewareTestController::driverIndex
 * @see app/Http/Controllers/MiddlewareTestController.php:15
 * @route '/test/driver/driver-test'
 */
        driverIndexForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: driverIndex.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    driverIndex.form = driverIndexForm
/**
* @see \App\Http\Controllers\MiddlewareTestController::adminIndex
 * @see app/Http/Controllers/MiddlewareTestController.php:20
 * @route '/test/admin/admin-test'
 */
export const adminIndex = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: adminIndex.url(options),
    method: 'get',
})

adminIndex.definition = {
    methods: ["get","head"],
    url: '/test/admin/admin-test',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\MiddlewareTestController::adminIndex
 * @see app/Http/Controllers/MiddlewareTestController.php:20
 * @route '/test/admin/admin-test'
 */
adminIndex.url = (options?: RouteQueryOptions) => {
    return adminIndex.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\MiddlewareTestController::adminIndex
 * @see app/Http/Controllers/MiddlewareTestController.php:20
 * @route '/test/admin/admin-test'
 */
adminIndex.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: adminIndex.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\MiddlewareTestController::adminIndex
 * @see app/Http/Controllers/MiddlewareTestController.php:20
 * @route '/test/admin/admin-test'
 */
adminIndex.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: adminIndex.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\MiddlewareTestController::adminIndex
 * @see app/Http/Controllers/MiddlewareTestController.php:20
 * @route '/test/admin/admin-test'
 */
    const adminIndexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: adminIndex.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\MiddlewareTestController::adminIndex
 * @see app/Http/Controllers/MiddlewareTestController.php:20
 * @route '/test/admin/admin-test'
 */
        adminIndexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: adminIndex.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\MiddlewareTestController::adminIndex
 * @see app/Http/Controllers/MiddlewareTestController.php:20
 * @route '/test/admin/admin-test'
 */
        adminIndexForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: adminIndex.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    adminIndex.form = adminIndexForm
/**
* @see \App\Http\Controllers\MiddlewareTestController::customerIndex
 * @see app/Http/Controllers/MiddlewareTestController.php:25
 * @route '/test/customer/customer-test'
 */
export const customerIndex = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: customerIndex.url(options),
    method: 'get',
})

customerIndex.definition = {
    methods: ["get","head"],
    url: '/test/customer/customer-test',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\MiddlewareTestController::customerIndex
 * @see app/Http/Controllers/MiddlewareTestController.php:25
 * @route '/test/customer/customer-test'
 */
customerIndex.url = (options?: RouteQueryOptions) => {
    return customerIndex.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\MiddlewareTestController::customerIndex
 * @see app/Http/Controllers/MiddlewareTestController.php:25
 * @route '/test/customer/customer-test'
 */
customerIndex.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: customerIndex.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\MiddlewareTestController::customerIndex
 * @see app/Http/Controllers/MiddlewareTestController.php:25
 * @route '/test/customer/customer-test'
 */
customerIndex.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: customerIndex.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\MiddlewareTestController::customerIndex
 * @see app/Http/Controllers/MiddlewareTestController.php:25
 * @route '/test/customer/customer-test'
 */
    const customerIndexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: customerIndex.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\MiddlewareTestController::customerIndex
 * @see app/Http/Controllers/MiddlewareTestController.php:25
 * @route '/test/customer/customer-test'
 */
        customerIndexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: customerIndex.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\MiddlewareTestController::customerIndex
 * @see app/Http/Controllers/MiddlewareTestController.php:25
 * @route '/test/customer/customer-test'
 */
        customerIndexForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: customerIndex.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    customerIndex.form = customerIndexForm
const MiddlewareTestController = { login, authIndex, dashboard, driverIndex, adminIndex, customerIndex }

export default MiddlewareTestController