import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../wayfinder'
/**
* @see \App\Http\Controllers\DriverController::goOnline
 * @see app/Http/Controllers/DriverController.php:17
 * @route '/api/driver/go-online'
 */
export const goOnline = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: goOnline.url(options),
    method: 'post',
})

goOnline.definition = {
    methods: ["post"],
    url: '/api/driver/go-online',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\DriverController::goOnline
 * @see app/Http/Controllers/DriverController.php:17
 * @route '/api/driver/go-online'
 */
goOnline.url = (options?: RouteQueryOptions) => {
    return goOnline.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverController::goOnline
 * @see app/Http/Controllers/DriverController.php:17
 * @route '/api/driver/go-online'
 */
goOnline.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: goOnline.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\DriverController::goOnline
 * @see app/Http/Controllers/DriverController.php:17
 * @route '/api/driver/go-online'
 */
    const goOnlineForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: goOnline.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\DriverController::goOnline
 * @see app/Http/Controllers/DriverController.php:17
 * @route '/api/driver/go-online'
 */
        goOnlineForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: goOnline.url(options),
            method: 'post',
        })
    
    goOnline.form = goOnlineForm
/**
* @see \App\Http\Controllers\DriverController::goOffline
 * @see app/Http/Controllers/DriverController.php:46
 * @route '/api/driver/go-offline'
 */
export const goOffline = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: goOffline.url(options),
    method: 'post',
})

goOffline.definition = {
    methods: ["post"],
    url: '/api/driver/go-offline',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\DriverController::goOffline
 * @see app/Http/Controllers/DriverController.php:46
 * @route '/api/driver/go-offline'
 */
goOffline.url = (options?: RouteQueryOptions) => {
    return goOffline.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverController::goOffline
 * @see app/Http/Controllers/DriverController.php:46
 * @route '/api/driver/go-offline'
 */
goOffline.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: goOffline.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\DriverController::goOffline
 * @see app/Http/Controllers/DriverController.php:46
 * @route '/api/driver/go-offline'
 */
    const goOfflineForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: goOffline.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\DriverController::goOffline
 * @see app/Http/Controllers/DriverController.php:46
 * @route '/api/driver/go-offline'
 */
        goOfflineForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: goOffline.url(options),
            method: 'post',
        })
    
    goOffline.form = goOfflineForm
/**
* @see \App\Http\Controllers\DriverController::updateLocation
 * @see app/Http/Controllers/DriverController.php:62
 * @route '/api/driver/update-location'
 */
export const updateLocation = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: updateLocation.url(options),
    method: 'post',
})

updateLocation.definition = {
    methods: ["post"],
    url: '/api/driver/update-location',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\DriverController::updateLocation
 * @see app/Http/Controllers/DriverController.php:62
 * @route '/api/driver/update-location'
 */
updateLocation.url = (options?: RouteQueryOptions) => {
    return updateLocation.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverController::updateLocation
 * @see app/Http/Controllers/DriverController.php:62
 * @route '/api/driver/update-location'
 */
updateLocation.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: updateLocation.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\DriverController::updateLocation
 * @see app/Http/Controllers/DriverController.php:62
 * @route '/api/driver/update-location'
 */
    const updateLocationForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: updateLocation.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\DriverController::updateLocation
 * @see app/Http/Controllers/DriverController.php:62
 * @route '/api/driver/update-location'
 */
        updateLocationForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: updateLocation.url(options),
            method: 'post',
        })
    
    updateLocation.form = updateLocationForm
/**
* @see \App\Http\Controllers\DriverController::createProfile
 * @see app/Http/Controllers/DriverController.php:97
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
* @see \App\Http\Controllers\DriverController::createProfile
 * @see app/Http/Controllers/DriverController.php:97
 * @route '/api/driver/create-profile'
 */
createProfile.url = (options?: RouteQueryOptions) => {
    return createProfile.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverController::createProfile
 * @see app/Http/Controllers/DriverController.php:97
 * @route '/api/driver/create-profile'
 */
createProfile.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: createProfile.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\DriverController::createProfile
 * @see app/Http/Controllers/DriverController.php:97
 * @route '/api/driver/create-profile'
 */
    const createProfileForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: createProfile.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\DriverController::createProfile
 * @see app/Http/Controllers/DriverController.php:97
 * @route '/api/driver/create-profile'
 */
        createProfileForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: createProfile.url(options),
            method: 'post',
        })
    
    createProfile.form = createProfileForm
/**
* @see \App\Http\Controllers\DriverController::getProfileCard
 * @see app/Http/Controllers/DriverController.php:152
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
* @see \App\Http\Controllers\DriverController::getProfileCard
 * @see app/Http/Controllers/DriverController.php:152
 * @route '/api/driver/get-profile-card'
 */
getProfileCard.url = (options?: RouteQueryOptions) => {
    return getProfileCard.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverController::getProfileCard
 * @see app/Http/Controllers/DriverController.php:152
 * @route '/api/driver/get-profile-card'
 */
getProfileCard.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getProfileCard.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\DriverController::getProfileCard
 * @see app/Http/Controllers/DriverController.php:152
 * @route '/api/driver/get-profile-card'
 */
getProfileCard.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: getProfileCard.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\DriverController::getProfileCard
 * @see app/Http/Controllers/DriverController.php:152
 * @route '/api/driver/get-profile-card'
 */
    const getProfileCardForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: getProfileCard.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\DriverController::getProfileCard
 * @see app/Http/Controllers/DriverController.php:152
 * @route '/api/driver/get-profile-card'
 */
        getProfileCardForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: getProfileCard.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\DriverController::getProfileCard
 * @see app/Http/Controllers/DriverController.php:152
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
const driver = {
    goOnline: Object.assign(goOnline, goOnline),
goOffline: Object.assign(goOffline, goOffline),
updateLocation: Object.assign(updateLocation, updateLocation),
createProfile: Object.assign(createProfile, createProfile),
getProfileCard: Object.assign(getProfileCard, getProfileCard),
}

export default driver