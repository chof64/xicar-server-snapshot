import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../wayfinder'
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
* @see \App\Http\Controllers\DriverController::goOnline
 * @see app/Http/Controllers/DriverController.php:23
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
 * @see app/Http/Controllers/DriverController.php:23
 * @route '/api/driver/go-online'
 */
goOnline.url = (options?: RouteQueryOptions) => {
    return goOnline.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverController::goOnline
 * @see app/Http/Controllers/DriverController.php:23
 * @route '/api/driver/go-online'
 */
goOnline.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: goOnline.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\DriverController::goOnline
 * @see app/Http/Controllers/DriverController.php:23
 * @route '/api/driver/go-online'
 */
    const goOnlineForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: goOnline.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\DriverController::goOnline
 * @see app/Http/Controllers/DriverController.php:23
 * @route '/api/driver/go-online'
 */
        goOnlineForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: goOnline.url(options),
            method: 'post',
        })
    
    goOnline.form = goOnlineForm
/**
* @see \App\Http\Controllers\DriverController::goOffline
 * @see app/Http/Controllers/DriverController.php:72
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
 * @see app/Http/Controllers/DriverController.php:72
 * @route '/api/driver/go-offline'
 */
goOffline.url = (options?: RouteQueryOptions) => {
    return goOffline.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverController::goOffline
 * @see app/Http/Controllers/DriverController.php:72
 * @route '/api/driver/go-offline'
 */
goOffline.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: goOffline.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\DriverController::goOffline
 * @see app/Http/Controllers/DriverController.php:72
 * @route '/api/driver/go-offline'
 */
    const goOfflineForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: goOffline.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\DriverController::goOffline
 * @see app/Http/Controllers/DriverController.php:72
 * @route '/api/driver/go-offline'
 */
        goOfflineForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: goOffline.url(options),
            method: 'post',
        })
    
    goOffline.form = goOfflineForm
/**
* @see \App\Http\Controllers\DriverController::updateLocation
 * @see app/Http/Controllers/DriverController.php:113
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
 * @see app/Http/Controllers/DriverController.php:113
 * @route '/api/driver/update-location'
 */
updateLocation.url = (options?: RouteQueryOptions) => {
    return updateLocation.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverController::updateLocation
 * @see app/Http/Controllers/DriverController.php:113
 * @route '/api/driver/update-location'
 */
updateLocation.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: updateLocation.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\DriverController::updateLocation
 * @see app/Http/Controllers/DriverController.php:113
 * @route '/api/driver/update-location'
 */
    const updateLocationForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: updateLocation.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\DriverController::updateLocation
 * @see app/Http/Controllers/DriverController.php:113
 * @route '/api/driver/update-location'
 */
        updateLocationForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: updateLocation.url(options),
            method: 'post',
        })
    
    updateLocation.form = updateLocationForm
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
* @see \App\Http\Controllers\DriverController::acceptBooking
 * @see app/Http/Controllers/DriverController.php:166
 * @route '/api/driver/bookings/{bookingID}/accept'
 */
export const acceptBooking = (args: { bookingID: string | number } | [bookingID: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: acceptBooking.url(args, options),
    method: 'post',
})

acceptBooking.definition = {
    methods: ["post"],
    url: '/api/driver/bookings/{bookingID}/accept',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\DriverController::acceptBooking
 * @see app/Http/Controllers/DriverController.php:166
 * @route '/api/driver/bookings/{bookingID}/accept'
 */
acceptBooking.url = (args: { bookingID: string | number } | [bookingID: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { bookingID: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    bookingID: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        bookingID: args.bookingID,
                }

    return acceptBooking.definition.url
            .replace('{bookingID}', parsedArgs.bookingID.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverController::acceptBooking
 * @see app/Http/Controllers/DriverController.php:166
 * @route '/api/driver/bookings/{bookingID}/accept'
 */
acceptBooking.post = (args: { bookingID: string | number } | [bookingID: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: acceptBooking.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\DriverController::acceptBooking
 * @see app/Http/Controllers/DriverController.php:166
 * @route '/api/driver/bookings/{bookingID}/accept'
 */
    const acceptBookingForm = (args: { bookingID: string | number } | [bookingID: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: acceptBooking.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\DriverController::acceptBooking
 * @see app/Http/Controllers/DriverController.php:166
 * @route '/api/driver/bookings/{bookingID}/accept'
 */
        acceptBookingForm.post = (args: { bookingID: string | number } | [bookingID: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: acceptBooking.url(args, options),
            method: 'post',
        })
    
    acceptBooking.form = acceptBookingForm
/**
* @see \App\Http\Controllers\DriverController::startTrip
 * @see app/Http/Controllers/DriverController.php:227
 * @route '/api/driver/bookings/start-trip'
 */
export const startTrip = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: startTrip.url(options),
    method: 'post',
})

startTrip.definition = {
    methods: ["post"],
    url: '/api/driver/bookings/start-trip',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\DriverController::startTrip
 * @see app/Http/Controllers/DriverController.php:227
 * @route '/api/driver/bookings/start-trip'
 */
startTrip.url = (options?: RouteQueryOptions) => {
    return startTrip.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverController::startTrip
 * @see app/Http/Controllers/DriverController.php:227
 * @route '/api/driver/bookings/start-trip'
 */
startTrip.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: startTrip.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\DriverController::startTrip
 * @see app/Http/Controllers/DriverController.php:227
 * @route '/api/driver/bookings/start-trip'
 */
    const startTripForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: startTrip.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\DriverController::startTrip
 * @see app/Http/Controllers/DriverController.php:227
 * @route '/api/driver/bookings/start-trip'
 */
        startTripForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: startTrip.url(options),
            method: 'post',
        })
    
    startTrip.form = startTripForm
/**
* @see \App\Http\Controllers\DriverController::endTrip
 * @see app/Http/Controllers/DriverController.php:271
 * @route '/api/driver/booking/end-trip'
 */
export const endTrip = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: endTrip.url(options),
    method: 'post',
})

endTrip.definition = {
    methods: ["post"],
    url: '/api/driver/booking/end-trip',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\DriverController::endTrip
 * @see app/Http/Controllers/DriverController.php:271
 * @route '/api/driver/booking/end-trip'
 */
endTrip.url = (options?: RouteQueryOptions) => {
    return endTrip.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverController::endTrip
 * @see app/Http/Controllers/DriverController.php:271
 * @route '/api/driver/booking/end-trip'
 */
endTrip.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: endTrip.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\DriverController::endTrip
 * @see app/Http/Controllers/DriverController.php:271
 * @route '/api/driver/booking/end-trip'
 */
    const endTripForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: endTrip.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\DriverController::endTrip
 * @see app/Http/Controllers/DriverController.php:271
 * @route '/api/driver/booking/end-trip'
 */
        endTripForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: endTrip.url(options),
            method: 'post',
        })
    
    endTrip.form = endTripForm
const driver = {
    verifyLogin: Object.assign(verifyLogin, verifyLogin),
goOnline: Object.assign(goOnline, goOnline),
goOffline: Object.assign(goOffline, goOffline),
updateLocation: Object.assign(updateLocation, updateLocation),
createProfile: Object.assign(createProfile, createProfile),
getProfileCard: Object.assign(getProfileCard, getProfileCard),
getUserInfo: Object.assign(getUserInfo, getUserInfo),
acceptBooking: Object.assign(acceptBooking, acceptBooking),
startTrip: Object.assign(startTrip, startTrip),
endTrip: Object.assign(endTrip, endTrip),
}

export default driver