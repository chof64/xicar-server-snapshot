import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../wayfinder'
/**
* @see \Laravel\Fortify\Http\Controllers\AuthenticatedSessionController::login
 * @see vendor/laravel/fortify/src/Http/Controllers/AuthenticatedSessionController.php:47
 * @route '/login'
 */
export const login = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: login.url(options),
    method: 'get',
})

login.definition = {
    methods: ["get","head"],
    url: '/login',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Laravel\Fortify\Http\Controllers\AuthenticatedSessionController::login
 * @see vendor/laravel/fortify/src/Http/Controllers/AuthenticatedSessionController.php:47
 * @route '/login'
 */
login.url = (options?: RouteQueryOptions) => {
    return login.definition.url + queryParams(options)
}

/**
* @see \Laravel\Fortify\Http\Controllers\AuthenticatedSessionController::login
 * @see vendor/laravel/fortify/src/Http/Controllers/AuthenticatedSessionController.php:47
 * @route '/login'
 */
login.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: login.url(options),
    method: 'get',
})
/**
* @see \Laravel\Fortify\Http\Controllers\AuthenticatedSessionController::login
 * @see vendor/laravel/fortify/src/Http/Controllers/AuthenticatedSessionController.php:47
 * @route '/login'
 */
login.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: login.url(options),
    method: 'head',
})

    /**
* @see \Laravel\Fortify\Http\Controllers\AuthenticatedSessionController::login
 * @see vendor/laravel/fortify/src/Http/Controllers/AuthenticatedSessionController.php:47
 * @route '/login'
 */
    const loginForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: login.url(options),
        method: 'get',
    })

            /**
* @see \Laravel\Fortify\Http\Controllers\AuthenticatedSessionController::login
 * @see vendor/laravel/fortify/src/Http/Controllers/AuthenticatedSessionController.php:47
 * @route '/login'
 */
        loginForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: login.url(options),
            method: 'get',
        })
            /**
* @see \Laravel\Fortify\Http\Controllers\AuthenticatedSessionController::login
 * @see vendor/laravel/fortify/src/Http/Controllers/AuthenticatedSessionController.php:47
 * @route '/login'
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
* @see \App\Http\Controllers\LoginController::login
 * @see app/Http/Controllers/LoginController.php:18
 * @route '/'
 */
export const login = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: login.url(options),
    method: 'get',
})

login.definition = {
    methods: ["get","head"],
    url: '/',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\LoginController::login
 * @see app/Http/Controllers/LoginController.php:18
 * @route '/'
 */
login.url = (options?: RouteQueryOptions) => {
    return login.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\LoginController::login
 * @see app/Http/Controllers/LoginController.php:18
 * @route '/'
 */
login.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: login.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\LoginController::login
 * @see app/Http/Controllers/LoginController.php:18
 * @route '/'
 */
login.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: login.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\LoginController::login
 * @see app/Http/Controllers/LoginController.php:18
 * @route '/'
 */
    const loginForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: login.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\LoginController::login
 * @see app/Http/Controllers/LoginController.php:18
 * @route '/'
 */
        loginForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: login.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\LoginController::login
 * @see app/Http/Controllers/LoginController.php:18
 * @route '/'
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
* @see \Laravel\Fortify\Http\Controllers\AuthenticatedSessionController::logout
 * @see vendor/laravel/fortify/src/Http/Controllers/AuthenticatedSessionController.php:100
 * @route '/logout'
 */
export const logout = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: logout.url(options),
    method: 'post',
})

logout.definition = {
    methods: ["post"],
    url: '/logout',
} satisfies RouteDefinition<["post"]>

/**
* @see \Laravel\Fortify\Http\Controllers\AuthenticatedSessionController::logout
 * @see vendor/laravel/fortify/src/Http/Controllers/AuthenticatedSessionController.php:100
 * @route '/logout'
 */
logout.url = (options?: RouteQueryOptions) => {
    return logout.definition.url + queryParams(options)
}

/**
* @see \Laravel\Fortify\Http\Controllers\AuthenticatedSessionController::logout
 * @see vendor/laravel/fortify/src/Http/Controllers/AuthenticatedSessionController.php:100
 * @route '/logout'
 */
logout.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: logout.url(options),
    method: 'post',
})

    /**
* @see \Laravel\Fortify\Http\Controllers\AuthenticatedSessionController::logout
 * @see vendor/laravel/fortify/src/Http/Controllers/AuthenticatedSessionController.php:100
 * @route '/logout'
 */
    const logoutForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: logout.url(options),
        method: 'post',
    })

            /**
* @see \Laravel\Fortify\Http\Controllers\AuthenticatedSessionController::logout
 * @see vendor/laravel/fortify/src/Http/Controllers/AuthenticatedSessionController.php:100
 * @route '/logout'
 */
        logoutForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: logout.url(options),
            method: 'post',
        })
    
    logout.form = logoutForm
/**
* @see \App\Http\Controllers\CustomerAccountController::createUserAccount
 * @see app/Http/Controllers/CustomerAccountController.php:16
 * @route '/api/create-user-account'
 */
export const createUserAccount = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: createUserAccount.url(options),
    method: 'post',
})

createUserAccount.definition = {
    methods: ["post"],
    url: '/api/create-user-account',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\CustomerAccountController::createUserAccount
 * @see app/Http/Controllers/CustomerAccountController.php:16
 * @route '/api/create-user-account'
 */
createUserAccount.url = (options?: RouteQueryOptions) => {
    return createUserAccount.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\CustomerAccountController::createUserAccount
 * @see app/Http/Controllers/CustomerAccountController.php:16
 * @route '/api/create-user-account'
 */
createUserAccount.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: createUserAccount.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\CustomerAccountController::createUserAccount
 * @see app/Http/Controllers/CustomerAccountController.php:16
 * @route '/api/create-user-account'
 */
    const createUserAccountForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: createUserAccount.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\CustomerAccountController::createUserAccount
 * @see app/Http/Controllers/CustomerAccountController.php:16
 * @route '/api/create-user-account'
 */
        createUserAccountForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: createUserAccount.url(options),
            method: 'post',
        })
    
    createUserAccount.form = createUserAccountForm
/**
* @see \App\Http\Controllers\DriverAccountController::createDriverAccount
 * @see app/Http/Controllers/DriverAccountController.php:143
 * @route '/api/create-driver-account'
 */
export const createDriverAccount = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: createDriverAccount.url(options),
    method: 'post',
})

createDriverAccount.definition = {
    methods: ["post"],
    url: '/api/create-driver-account',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\DriverAccountController::createDriverAccount
 * @see app/Http/Controllers/DriverAccountController.php:143
 * @route '/api/create-driver-account'
 */
createDriverAccount.url = (options?: RouteQueryOptions) => {
    return createDriverAccount.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverAccountController::createDriverAccount
 * @see app/Http/Controllers/DriverAccountController.php:143
 * @route '/api/create-driver-account'
 */
createDriverAccount.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: createDriverAccount.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\DriverAccountController::createDriverAccount
 * @see app/Http/Controllers/DriverAccountController.php:143
 * @route '/api/create-driver-account'
 */
    const createDriverAccountForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: createDriverAccount.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\DriverAccountController::createDriverAccount
 * @see app/Http/Controllers/DriverAccountController.php:143
 * @route '/api/create-driver-account'
 */
        createDriverAccountForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: createDriverAccount.url(options),
            method: 'post',
        })
    
    createDriverAccount.form = createDriverAccountForm
/**
* @see \App\Http\Controllers\Account\AuthController::requestOTP
 * @see app/Http/Controllers/Account/AuthController.php:11
 * @route '/api/otp/send'
 */
export const requestOTP = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: requestOTP.url(options),
    method: 'post',
})

requestOTP.definition = {
    methods: ["post"],
    url: '/api/otp/send',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Account\AuthController::requestOTP
 * @see app/Http/Controllers/Account/AuthController.php:11
 * @route '/api/otp/send'
 */
requestOTP.url = (options?: RouteQueryOptions) => {
    return requestOTP.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Account\AuthController::requestOTP
 * @see app/Http/Controllers/Account/AuthController.php:11
 * @route '/api/otp/send'
 */
requestOTP.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: requestOTP.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Account\AuthController::requestOTP
 * @see app/Http/Controllers/Account/AuthController.php:11
 * @route '/api/otp/send'
 */
    const requestOTPForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: requestOTP.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Account\AuthController::requestOTP
 * @see app/Http/Controllers/Account/AuthController.php:11
 * @route '/api/otp/send'
 */
        requestOTPForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: requestOTP.url(options),
            method: 'post',
        })
    
    requestOTP.form = requestOTPForm
/**
* @see \App\Http\Controllers\Account\AuthController::verifyOTP
 * @see app/Http/Controllers/Account/AuthController.php:32
 * @route '/api/otp/verify'
 */
export const verifyOTP = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: verifyOTP.url(options),
    method: 'post',
})

verifyOTP.definition = {
    methods: ["post"],
    url: '/api/otp/verify',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Account\AuthController::verifyOTP
 * @see app/Http/Controllers/Account/AuthController.php:32
 * @route '/api/otp/verify'
 */
verifyOTP.url = (options?: RouteQueryOptions) => {
    return verifyOTP.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Account\AuthController::verifyOTP
 * @see app/Http/Controllers/Account/AuthController.php:32
 * @route '/api/otp/verify'
 */
verifyOTP.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: verifyOTP.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Account\AuthController::verifyOTP
 * @see app/Http/Controllers/Account/AuthController.php:32
 * @route '/api/otp/verify'
 */
    const verifyOTPForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: verifyOTP.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Account\AuthController::verifyOTP
 * @see app/Http/Controllers/Account/AuthController.php:32
 * @route '/api/otp/verify'
 */
        verifyOTPForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: verifyOTP.url(options),
            method: 'post',
        })
    
    verifyOTP.form = verifyOTPForm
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