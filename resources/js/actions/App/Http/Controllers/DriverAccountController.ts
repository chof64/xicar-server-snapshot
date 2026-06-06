import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\DriverAccountController::verifyLogin
 * @see app/Http/Controllers/DriverAccountController.php:171
 * @route '/api/driver/verify-login'
 */
export const verifyLogin = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: verifyLogin.url(options),
    method: 'get',
})

verifyLogin.definition = {
    methods: ["get","head"],
    url: '/api/driver/verify-login',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\DriverAccountController::verifyLogin
 * @see app/Http/Controllers/DriverAccountController.php:171
 * @route '/api/driver/verify-login'
 */
verifyLogin.url = (options?: RouteQueryOptions) => {
    return verifyLogin.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverAccountController::verifyLogin
 * @see app/Http/Controllers/DriverAccountController.php:171
 * @route '/api/driver/verify-login'
 */
verifyLogin.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: verifyLogin.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\DriverAccountController::verifyLogin
 * @see app/Http/Controllers/DriverAccountController.php:171
 * @route '/api/driver/verify-login'
 */
verifyLogin.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: verifyLogin.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\DriverAccountController::verifyLogin
 * @see app/Http/Controllers/DriverAccountController.php:171
 * @route '/api/driver/verify-login'
 */
    const verifyLoginForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: verifyLogin.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\DriverAccountController::verifyLogin
 * @see app/Http/Controllers/DriverAccountController.php:171
 * @route '/api/driver/verify-login'
 */
        verifyLoginForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: verifyLogin.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\DriverAccountController::verifyLogin
 * @see app/Http/Controllers/DriverAccountController.php:171
 * @route '/api/driver/verify-login'
 */
        verifyLoginForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: verifyLogin.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    verifyLogin.form = verifyLoginForm
/**
* @see \App\Http\Controllers\DriverAccountController::createProfile
 * @see app/Http/Controllers/DriverAccountController.php:21
 * @route '/api/driver/create-profile'
 */
export const createProfile = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: createProfile.url(options),
    method: 'post',
})

createProfile.definition = {
    methods: ["post"],
    url: '/api/driver/create-profile',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\DriverAccountController::createProfile
 * @see app/Http/Controllers/DriverAccountController.php:21
 * @route '/api/driver/create-profile'
 */
createProfile.url = (options?: RouteQueryOptions) => {
    return createProfile.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverAccountController::createProfile
 * @see app/Http/Controllers/DriverAccountController.php:21
 * @route '/api/driver/create-profile'
 */
createProfile.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: createProfile.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\DriverAccountController::createProfile
 * @see app/Http/Controllers/DriverAccountController.php:21
 * @route '/api/driver/create-profile'
 */
    const createProfileForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: createProfile.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\DriverAccountController::createProfile
 * @see app/Http/Controllers/DriverAccountController.php:21
 * @route '/api/driver/create-profile'
 */
        createProfileForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: createProfile.url(options),
            method: 'post',
        })
    
    createProfile.form = createProfileForm
/**
* @see \App\Http\Controllers\DriverAccountController::getProfileCard
 * @see app/Http/Controllers/DriverAccountController.php:76
 * @route '/api/driver/get-profile-card'
 */
export const getProfileCard = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getProfileCard.url(options),
    method: 'get',
})

getProfileCard.definition = {
    methods: ["get","head"],
    url: '/api/driver/get-profile-card',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\DriverAccountController::getProfileCard
 * @see app/Http/Controllers/DriverAccountController.php:76
 * @route '/api/driver/get-profile-card'
 */
getProfileCard.url = (options?: RouteQueryOptions) => {
    return getProfileCard.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverAccountController::getProfileCard
 * @see app/Http/Controllers/DriverAccountController.php:76
 * @route '/api/driver/get-profile-card'
 */
getProfileCard.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getProfileCard.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\DriverAccountController::getProfileCard
 * @see app/Http/Controllers/DriverAccountController.php:76
 * @route '/api/driver/get-profile-card'
 */
getProfileCard.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: getProfileCard.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\DriverAccountController::getProfileCard
 * @see app/Http/Controllers/DriverAccountController.php:76
 * @route '/api/driver/get-profile-card'
 */
    const getProfileCardForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: getProfileCard.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\DriverAccountController::getProfileCard
 * @see app/Http/Controllers/DriverAccountController.php:76
 * @route '/api/driver/get-profile-card'
 */
        getProfileCardForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: getProfileCard.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\DriverAccountController::getProfileCard
 * @see app/Http/Controllers/DriverAccountController.php:76
 * @route '/api/driver/get-profile-card'
 */
        getProfileCardForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: getProfileCard.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    getProfileCard.form = getProfileCardForm
/**
* @see \App\Http\Controllers\DriverAccountController::getUserInfo
 * @see app/Http/Controllers/DriverAccountController.php:96
 * @route '/api/driver/get-user-info'
 */
export const getUserInfo = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getUserInfo.url(options),
    method: 'get',
})

getUserInfo.definition = {
    methods: ["get","head"],
    url: '/api/driver/get-user-info',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\DriverAccountController::getUserInfo
 * @see app/Http/Controllers/DriverAccountController.php:96
 * @route '/api/driver/get-user-info'
 */
getUserInfo.url = (options?: RouteQueryOptions) => {
    return getUserInfo.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverAccountController::getUserInfo
 * @see app/Http/Controllers/DriverAccountController.php:96
 * @route '/api/driver/get-user-info'
 */
getUserInfo.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getUserInfo.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\DriverAccountController::getUserInfo
 * @see app/Http/Controllers/DriverAccountController.php:96
 * @route '/api/driver/get-user-info'
 */
getUserInfo.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: getUserInfo.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\DriverAccountController::getUserInfo
 * @see app/Http/Controllers/DriverAccountController.php:96
 * @route '/api/driver/get-user-info'
 */
    const getUserInfoForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: getUserInfo.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\DriverAccountController::getUserInfo
 * @see app/Http/Controllers/DriverAccountController.php:96
 * @route '/api/driver/get-user-info'
 */
        getUserInfoForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: getUserInfo.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\DriverAccountController::getUserInfo
 * @see app/Http/Controllers/DriverAccountController.php:96
 * @route '/api/driver/get-user-info'
 */
        getUserInfoForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: getUserInfo.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    getUserInfo.form = getUserInfoForm
/**
* @see \App\Http\Controllers\DriverAccountController::createDriverAccount
 * @see app/Http/Controllers/DriverAccountController.php:115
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
 * @see app/Http/Controllers/DriverAccountController.php:115
 * @route '/api/create-driver-account'
 */
createDriverAccount.url = (options?: RouteQueryOptions) => {
    return createDriverAccount.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverAccountController::createDriverAccount
 * @see app/Http/Controllers/DriverAccountController.php:115
 * @route '/api/create-driver-account'
 */
createDriverAccount.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: createDriverAccount.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\DriverAccountController::createDriverAccount
 * @see app/Http/Controllers/DriverAccountController.php:115
 * @route '/api/create-driver-account'
 */
    const createDriverAccountForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: createDriverAccount.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\DriverAccountController::createDriverAccount
 * @see app/Http/Controllers/DriverAccountController.php:115
 * @route '/api/create-driver-account'
 */
        createDriverAccountForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: createDriverAccount.url(options),
            method: 'post',
        })
    
    createDriverAccount.form = createDriverAccountForm
const DriverAccountController = { verifyLogin, createProfile, getProfileCard, getUserInfo, createDriverAccount }

export default DriverAccountController