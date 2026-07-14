import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Account\AuthController::requestOTP
 * @see app/Http/Controllers/Account/AuthController.php:17
 * @route '/api/auth/otp/send'
 */
export const requestOTP = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: requestOTP.url(options),
    method: 'post',
})

requestOTP.definition = {
    methods: ["post"],
    url: '/api/auth/otp/send',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Account\AuthController::requestOTP
 * @see app/Http/Controllers/Account/AuthController.php:17
 * @route '/api/auth/otp/send'
 */
requestOTP.url = (options?: RouteQueryOptions) => {
    return requestOTP.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Account\AuthController::requestOTP
 * @see app/Http/Controllers/Account/AuthController.php:17
 * @route '/api/auth/otp/send'
 */
requestOTP.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: requestOTP.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Account\AuthController::requestOTP
 * @see app/Http/Controllers/Account/AuthController.php:17
 * @route '/api/auth/otp/send'
 */
    const requestOTPForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: requestOTP.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Account\AuthController::requestOTP
 * @see app/Http/Controllers/Account/AuthController.php:17
 * @route '/api/auth/otp/send'
 */
        requestOTPForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: requestOTP.url(options),
            method: 'post',
        })
    
    requestOTP.form = requestOTPForm
/**
* @see \App\Http\Controllers\Account\AuthController::verifyOTP
 * @see app/Http/Controllers/Account/AuthController.php:39
 * @route '/api/auth/otp/verify'
 */
export const verifyOTP = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: verifyOTP.url(options),
    method: 'post',
})

verifyOTP.definition = {
    methods: ["post"],
    url: '/api/auth/otp/verify',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Account\AuthController::verifyOTP
 * @see app/Http/Controllers/Account/AuthController.php:39
 * @route '/api/auth/otp/verify'
 */
verifyOTP.url = (options?: RouteQueryOptions) => {
    return verifyOTP.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Account\AuthController::verifyOTP
 * @see app/Http/Controllers/Account/AuthController.php:39
 * @route '/api/auth/otp/verify'
 */
verifyOTP.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: verifyOTP.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Account\AuthController::verifyOTP
 * @see app/Http/Controllers/Account/AuthController.php:39
 * @route '/api/auth/otp/verify'
 */
    const verifyOTPForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: verifyOTP.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Account\AuthController::verifyOTP
 * @see app/Http/Controllers/Account/AuthController.php:39
 * @route '/api/auth/otp/verify'
 */
        verifyOTPForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: verifyOTP.url(options),
            method: 'post',
        })
    
    verifyOTP.form = verifyOTPForm
/**
* @see \App\Http\Controllers\Account\AuthController::refresh
 * @see app/Http/Controllers/Account/AuthController.php:83
 * @route '/api/auth/refresh'
 */
export const refresh = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: refresh.url(options),
    method: 'get',
})

refresh.definition = {
    methods: ["get","head"],
    url: '/api/auth/refresh',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Account\AuthController::refresh
 * @see app/Http/Controllers/Account/AuthController.php:83
 * @route '/api/auth/refresh'
 */
refresh.url = (options?: RouteQueryOptions) => {
    return refresh.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Account\AuthController::refresh
 * @see app/Http/Controllers/Account/AuthController.php:83
 * @route '/api/auth/refresh'
 */
refresh.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: refresh.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Account\AuthController::refresh
 * @see app/Http/Controllers/Account/AuthController.php:83
 * @route '/api/auth/refresh'
 */
refresh.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: refresh.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Account\AuthController::refresh
 * @see app/Http/Controllers/Account/AuthController.php:83
 * @route '/api/auth/refresh'
 */
    const refreshForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: refresh.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Account\AuthController::refresh
 * @see app/Http/Controllers/Account/AuthController.php:83
 * @route '/api/auth/refresh'
 */
        refreshForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: refresh.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Account\AuthController::refresh
 * @see app/Http/Controllers/Account/AuthController.php:83
 * @route '/api/auth/refresh'
 */
        refreshForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: refresh.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    refresh.form = refreshForm
/**
* @see \App\Http\Controllers\Account\AuthController::logout
 * @see app/Http/Controllers/Account/AuthController.php:74
 * @route '/api/auth/logout'
 */
export const logout = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: logout.url(options),
    method: 'post',
})

logout.definition = {
    methods: ["post"],
    url: '/api/auth/logout',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Account\AuthController::logout
 * @see app/Http/Controllers/Account/AuthController.php:74
 * @route '/api/auth/logout'
 */
logout.url = (options?: RouteQueryOptions) => {
    return logout.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Account\AuthController::logout
 * @see app/Http/Controllers/Account/AuthController.php:74
 * @route '/api/auth/logout'
 */
logout.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: logout.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Account\AuthController::logout
 * @see app/Http/Controllers/Account/AuthController.php:74
 * @route '/api/auth/logout'
 */
    const logoutForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: logout.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Account\AuthController::logout
 * @see app/Http/Controllers/Account/AuthController.php:74
 * @route '/api/auth/logout'
 */
        logoutForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: logout.url(options),
            method: 'post',
        })
    
    logout.form = logoutForm
const AuthController = { requestOTP, verifyOTP, refresh, logout }

export default AuthController