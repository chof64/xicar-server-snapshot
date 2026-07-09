import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\DriverController::getBookingHistory
 * @see app/Http/Controllers/DriverController.php:534
 * @route '/api/driver/bookings/get-history'
 */
export const getBookingHistory = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getBookingHistory.url(options),
    method: 'get',
})

getBookingHistory.definition = {
    methods: ["get","head"],
    url: '/api/driver/bookings/get-history',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\DriverController::getBookingHistory
 * @see app/Http/Controllers/DriverController.php:534
 * @route '/api/driver/bookings/get-history'
 */
getBookingHistory.url = (options?: RouteQueryOptions) => {
    return getBookingHistory.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverController::getBookingHistory
 * @see app/Http/Controllers/DriverController.php:534
 * @route '/api/driver/bookings/get-history'
 */
getBookingHistory.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getBookingHistory.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\DriverController::getBookingHistory
 * @see app/Http/Controllers/DriverController.php:534
 * @route '/api/driver/bookings/get-history'
 */
getBookingHistory.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: getBookingHistory.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\DriverController::getBookingHistory
 * @see app/Http/Controllers/DriverController.php:534
 * @route '/api/driver/bookings/get-history'
 */
    const getBookingHistoryForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: getBookingHistory.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\DriverController::getBookingHistory
 * @see app/Http/Controllers/DriverController.php:534
 * @route '/api/driver/bookings/get-history'
 */
        getBookingHistoryForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: getBookingHistory.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\DriverController::getBookingHistory
 * @see app/Http/Controllers/DriverController.php:534
 * @route '/api/driver/bookings/get-history'
 */
        getBookingHistoryForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: getBookingHistory.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    getBookingHistory.form = getBookingHistoryForm
/**
* @see \App\Http\Controllers\DriverController::goOnline
 * @see app/Http/Controllers/DriverController.php:31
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
 * @see app/Http/Controllers/DriverController.php:31
 * @route '/api/driver/go-online'
 */
goOnline.url = (options?: RouteQueryOptions) => {
    return goOnline.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverController::goOnline
 * @see app/Http/Controllers/DriverController.php:31
 * @route '/api/driver/go-online'
 */
goOnline.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: goOnline.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\DriverController::goOnline
 * @see app/Http/Controllers/DriverController.php:31
 * @route '/api/driver/go-online'
 */
    const goOnlineForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: goOnline.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\DriverController::goOnline
 * @see app/Http/Controllers/DriverController.php:31
 * @route '/api/driver/go-online'
 */
        goOnlineForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: goOnline.url(options),
            method: 'post',
        })
    
    goOnline.form = goOnlineForm
/**
* @see \App\Http\Controllers\DriverController::goOffline
 * @see app/Http/Controllers/DriverController.php:88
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
 * @see app/Http/Controllers/DriverController.php:88
 * @route '/api/driver/go-offline'
 */
goOffline.url = (options?: RouteQueryOptions) => {
    return goOffline.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverController::goOffline
 * @see app/Http/Controllers/DriverController.php:88
 * @route '/api/driver/go-offline'
 */
goOffline.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: goOffline.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\DriverController::goOffline
 * @see app/Http/Controllers/DriverController.php:88
 * @route '/api/driver/go-offline'
 */
    const goOfflineForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: goOffline.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\DriverController::goOffline
 * @see app/Http/Controllers/DriverController.php:88
 * @route '/api/driver/go-offline'
 */
        goOfflineForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: goOffline.url(options),
            method: 'post',
        })
    
    goOffline.form = goOfflineForm
/**
* @see \App\Http\Controllers\DriverController::updateLocation
 * @see app/Http/Controllers/DriverController.php:129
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
 * @see app/Http/Controllers/DriverController.php:129
 * @route '/api/driver/update-location'
 */
updateLocation.url = (options?: RouteQueryOptions) => {
    return updateLocation.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverController::updateLocation
 * @see app/Http/Controllers/DriverController.php:129
 * @route '/api/driver/update-location'
 */
updateLocation.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: updateLocation.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\DriverController::updateLocation
 * @see app/Http/Controllers/DriverController.php:129
 * @route '/api/driver/update-location'
 */
    const updateLocationForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: updateLocation.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\DriverController::updateLocation
 * @see app/Http/Controllers/DriverController.php:129
 * @route '/api/driver/update-location'
 */
        updateLocationForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: updateLocation.url(options),
            method: 'post',
        })
    
    updateLocation.form = updateLocationForm
/**
* @see \App\Http\Controllers\DriverController::acceptBooking
 * @see app/Http/Controllers/DriverController.php:190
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
 * @see app/Http/Controllers/DriverController.php:190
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
 * @see app/Http/Controllers/DriverController.php:190
 * @route '/api/driver/bookings/{bookingID}/accept'
 */
acceptBooking.post = (args: { bookingID: string | number } | [bookingID: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: acceptBooking.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\DriverController::acceptBooking
 * @see app/Http/Controllers/DriverController.php:190
 * @route '/api/driver/bookings/{bookingID}/accept'
 */
    const acceptBookingForm = (args: { bookingID: string | number } | [bookingID: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: acceptBooking.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\DriverController::acceptBooking
 * @see app/Http/Controllers/DriverController.php:190
 * @route '/api/driver/bookings/{bookingID}/accept'
 */
        acceptBookingForm.post = (args: { bookingID: string | number } | [bookingID: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: acceptBooking.url(args, options),
            method: 'post',
        })
    
    acceptBooking.form = acceptBookingForm
/**
* @see \App\Http\Controllers\DriverController::declineBooking
 * @see app/Http/Controllers/DriverController.php:258
 * @route '/api/driver/bookings/{bookingID}/decline'
 */
export const declineBooking = (args: { bookingID: string | number } | [bookingID: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: declineBooking.url(args, options),
    method: 'post',
})

declineBooking.definition = {
    methods: ["post"],
    url: '/api/driver/bookings/{bookingID}/decline',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\DriverController::declineBooking
 * @see app/Http/Controllers/DriverController.php:258
 * @route '/api/driver/bookings/{bookingID}/decline'
 */
declineBooking.url = (args: { bookingID: string | number } | [bookingID: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return declineBooking.definition.url
            .replace('{bookingID}', parsedArgs.bookingID.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverController::declineBooking
 * @see app/Http/Controllers/DriverController.php:258
 * @route '/api/driver/bookings/{bookingID}/decline'
 */
declineBooking.post = (args: { bookingID: string | number } | [bookingID: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: declineBooking.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\DriverController::declineBooking
 * @see app/Http/Controllers/DriverController.php:258
 * @route '/api/driver/bookings/{bookingID}/decline'
 */
    const declineBookingForm = (args: { bookingID: string | number } | [bookingID: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: declineBooking.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\DriverController::declineBooking
 * @see app/Http/Controllers/DriverController.php:258
 * @route '/api/driver/bookings/{bookingID}/decline'
 */
        declineBookingForm.post = (args: { bookingID: string | number } | [bookingID: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: declineBooking.url(args, options),
            method: 'post',
        })
    
    declineBooking.form = declineBookingForm
/**
* @see \App\Http\Controllers\DriverController::driverArrived
 * @see app/Http/Controllers/DriverController.php:494
 * @route '/api/driver/arrived'
 */
export const driverArrived = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: driverArrived.url(options),
    method: 'post',
})

driverArrived.definition = {
    methods: ["post"],
    url: '/api/driver/arrived',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\DriverController::driverArrived
 * @see app/Http/Controllers/DriverController.php:494
 * @route '/api/driver/arrived'
 */
driverArrived.url = (options?: RouteQueryOptions) => {
    return driverArrived.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverController::driverArrived
 * @see app/Http/Controllers/DriverController.php:494
 * @route '/api/driver/arrived'
 */
driverArrived.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: driverArrived.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\DriverController::driverArrived
 * @see app/Http/Controllers/DriverController.php:494
 * @route '/api/driver/arrived'
 */
    const driverArrivedForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: driverArrived.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\DriverController::driverArrived
 * @see app/Http/Controllers/DriverController.php:494
 * @route '/api/driver/arrived'
 */
        driverArrivedForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: driverArrived.url(options),
            method: 'post',
        })
    
    driverArrived.form = driverArrivedForm
/**
* @see \App\Http\Controllers\DriverController::startTrip
 * @see app/Http/Controllers/DriverController.php:313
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
 * @see app/Http/Controllers/DriverController.php:313
 * @route '/api/driver/bookings/start-trip'
 */
startTrip.url = (options?: RouteQueryOptions) => {
    return startTrip.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverController::startTrip
 * @see app/Http/Controllers/DriverController.php:313
 * @route '/api/driver/bookings/start-trip'
 */
startTrip.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: startTrip.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\DriverController::startTrip
 * @see app/Http/Controllers/DriverController.php:313
 * @route '/api/driver/bookings/start-trip'
 */
    const startTripForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: startTrip.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\DriverController::startTrip
 * @see app/Http/Controllers/DriverController.php:313
 * @route '/api/driver/bookings/start-trip'
 */
        startTripForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: startTrip.url(options),
            method: 'post',
        })
    
    startTrip.form = startTripForm
/**
* @see \App\Http\Controllers\DriverController::arrivedDestination
 * @see app/Http/Controllers/DriverController.php:573
 * @route '/api/driver/bookings/arrived-destination'
 */
export const arrivedDestination = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: arrivedDestination.url(options),
    method: 'post',
})

arrivedDestination.definition = {
    methods: ["post"],
    url: '/api/driver/bookings/arrived-destination',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\DriverController::arrivedDestination
 * @see app/Http/Controllers/DriverController.php:573
 * @route '/api/driver/bookings/arrived-destination'
 */
arrivedDestination.url = (options?: RouteQueryOptions) => {
    return arrivedDestination.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverController::arrivedDestination
 * @see app/Http/Controllers/DriverController.php:573
 * @route '/api/driver/bookings/arrived-destination'
 */
arrivedDestination.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: arrivedDestination.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\DriverController::arrivedDestination
 * @see app/Http/Controllers/DriverController.php:573
 * @route '/api/driver/bookings/arrived-destination'
 */
    const arrivedDestinationForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: arrivedDestination.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\DriverController::arrivedDestination
 * @see app/Http/Controllers/DriverController.php:573
 * @route '/api/driver/bookings/arrived-destination'
 */
        arrivedDestinationForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: arrivedDestination.url(options),
            method: 'post',
        })
    
    arrivedDestination.form = arrivedDestinationForm
/**
* @see \App\Http\Controllers\DriverController::endTrip
 * @see app/Http/Controllers/DriverController.php:419
 * @route '/api/driver/bookings/end-trip'
 */
export const endTrip = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: endTrip.url(options),
    method: 'post',
})

endTrip.definition = {
    methods: ["post"],
    url: '/api/driver/bookings/end-trip',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\DriverController::endTrip
 * @see app/Http/Controllers/DriverController.php:419
 * @route '/api/driver/bookings/end-trip'
 */
endTrip.url = (options?: RouteQueryOptions) => {
    return endTrip.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverController::endTrip
 * @see app/Http/Controllers/DriverController.php:419
 * @route '/api/driver/bookings/end-trip'
 */
endTrip.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: endTrip.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\DriverController::endTrip
 * @see app/Http/Controllers/DriverController.php:419
 * @route '/api/driver/bookings/end-trip'
 */
    const endTripForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: endTrip.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\DriverController::endTrip
 * @see app/Http/Controllers/DriverController.php:419
 * @route '/api/driver/bookings/end-trip'
 */
        endTripForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: endTrip.url(options),
            method: 'post',
        })
    
    endTrip.form = endTripForm
/**
* @see \App\Http\Controllers\DriverController::cancelTrip
 * @see app/Http/Controllers/DriverController.php:357
 * @route '/api/driver/bookings/cancel-trip'
 */
export const cancelTrip = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: cancelTrip.url(options),
    method: 'post',
})

cancelTrip.definition = {
    methods: ["post"],
    url: '/api/driver/bookings/cancel-trip',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\DriverController::cancelTrip
 * @see app/Http/Controllers/DriverController.php:357
 * @route '/api/driver/bookings/cancel-trip'
 */
cancelTrip.url = (options?: RouteQueryOptions) => {
    return cancelTrip.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverController::cancelTrip
 * @see app/Http/Controllers/DriverController.php:357
 * @route '/api/driver/bookings/cancel-trip'
 */
cancelTrip.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: cancelTrip.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\DriverController::cancelTrip
 * @see app/Http/Controllers/DriverController.php:357
 * @route '/api/driver/bookings/cancel-trip'
 */
    const cancelTripForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: cancelTrip.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\DriverController::cancelTrip
 * @see app/Http/Controllers/DriverController.php:357
 * @route '/api/driver/bookings/cancel-trip'
 */
        cancelTripForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: cancelTrip.url(options),
            method: 'post',
        })
    
    cancelTrip.form = cancelTripForm
/**
* @see \App\Http\Controllers\DriverController::sendMessage
 * @see app/Http/Controllers/DriverController.php:547
 * @route '/api/driver/bookings/send-message'
 */
export const sendMessage = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sendMessage.url(options),
    method: 'post',
})

sendMessage.definition = {
    methods: ["post"],
    url: '/api/driver/bookings/send-message',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\DriverController::sendMessage
 * @see app/Http/Controllers/DriverController.php:547
 * @route '/api/driver/bookings/send-message'
 */
sendMessage.url = (options?: RouteQueryOptions) => {
    return sendMessage.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverController::sendMessage
 * @see app/Http/Controllers/DriverController.php:547
 * @route '/api/driver/bookings/send-message'
 */
sendMessage.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sendMessage.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\DriverController::sendMessage
 * @see app/Http/Controllers/DriverController.php:547
 * @route '/api/driver/bookings/send-message'
 */
    const sendMessageForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: sendMessage.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\DriverController::sendMessage
 * @see app/Http/Controllers/DriverController.php:547
 * @route '/api/driver/bookings/send-message'
 */
        sendMessageForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: sendMessage.url(options),
            method: 'post',
        })
    
    sendMessage.form = sendMessageForm
const DriverController = { getBookingHistory, goOnline, goOffline, updateLocation, acceptBooking, declineBooking, driverArrived, startTrip, arrivedDestination, endTrip, cancelTrip, sendMessage }

export default DriverController