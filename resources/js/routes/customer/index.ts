import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../wayfinder'
/**
* @see \App\Http\Controllers\CustomerAccountController::verifyLogin
 * @see app/Http/Controllers/CustomerAccountController.php:72
 * @route '/api/customer/verify-login'
 */
export const verifyLogin = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: verifyLogin.url(options),
    method: 'get',
})

verifyLogin.definition = {
    methods: ["get","head"],
    url: '/api/customer/verify-login',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\CustomerAccountController::verifyLogin
 * @see app/Http/Controllers/CustomerAccountController.php:72
 * @route '/api/customer/verify-login'
 */
verifyLogin.url = (options?: RouteQueryOptions) => {
    return verifyLogin.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\CustomerAccountController::verifyLogin
 * @see app/Http/Controllers/CustomerAccountController.php:72
 * @route '/api/customer/verify-login'
 */
verifyLogin.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: verifyLogin.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\CustomerAccountController::verifyLogin
 * @see app/Http/Controllers/CustomerAccountController.php:72
 * @route '/api/customer/verify-login'
 */
verifyLogin.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: verifyLogin.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\CustomerAccountController::verifyLogin
 * @see app/Http/Controllers/CustomerAccountController.php:72
 * @route '/api/customer/verify-login'
 */
    const verifyLoginForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: verifyLogin.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\CustomerAccountController::verifyLogin
 * @see app/Http/Controllers/CustomerAccountController.php:72
 * @route '/api/customer/verify-login'
 */
        verifyLoginForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: verifyLogin.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\CustomerAccountController::verifyLogin
 * @see app/Http/Controllers/CustomerAccountController.php:72
 * @route '/api/customer/verify-login'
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
* @see \App\Http\Controllers\CustomerController::createBooking
 * @see app/Http/Controllers/CustomerController.php:22
 * @route '/api/customer/create-booking'
 */
export const createBooking = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: createBooking.url(options),
    method: 'post',
})

createBooking.definition = {
    methods: ["post"],
    url: '/api/customer/create-booking',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\CustomerController::createBooking
 * @see app/Http/Controllers/CustomerController.php:22
 * @route '/api/customer/create-booking'
 */
createBooking.url = (options?: RouteQueryOptions) => {
    return createBooking.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\CustomerController::createBooking
 * @see app/Http/Controllers/CustomerController.php:22
 * @route '/api/customer/create-booking'
 */
createBooking.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: createBooking.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\CustomerController::createBooking
 * @see app/Http/Controllers/CustomerController.php:22
 * @route '/api/customer/create-booking'
 */
    const createBookingForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: createBooking.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\CustomerController::createBooking
 * @see app/Http/Controllers/CustomerController.php:22
 * @route '/api/customer/create-booking'
 */
        createBookingForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: createBooking.url(options),
            method: 'post',
        })
    
    createBooking.form = createBookingForm
/**
* @see \App\Http\Controllers\CustomerController::cancelBooking
 * @see app/Http/Controllers/CustomerController.php:94
 * @route '/api/customer/cancel-booking'
 */
export const cancelBooking = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: cancelBooking.url(options),
    method: 'post',
})

cancelBooking.definition = {
    methods: ["post"],
    url: '/api/customer/cancel-booking',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\CustomerController::cancelBooking
 * @see app/Http/Controllers/CustomerController.php:94
 * @route '/api/customer/cancel-booking'
 */
cancelBooking.url = (options?: RouteQueryOptions) => {
    return cancelBooking.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\CustomerController::cancelBooking
 * @see app/Http/Controllers/CustomerController.php:94
 * @route '/api/customer/cancel-booking'
 */
cancelBooking.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: cancelBooking.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\CustomerController::cancelBooking
 * @see app/Http/Controllers/CustomerController.php:94
 * @route '/api/customer/cancel-booking'
 */
    const cancelBookingForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: cancelBooking.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\CustomerController::cancelBooking
 * @see app/Http/Controllers/CustomerController.php:94
 * @route '/api/customer/cancel-booking'
 */
        cancelBookingForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: cancelBooking.url(options),
            method: 'post',
        })
    
    cancelBooking.form = cancelBookingForm
/**
* @see \App\Http\Controllers\CustomerController::cancelTrip
 * @see app/Http/Controllers/CustomerController.php:158
 * @route '/api/customer/cancel-trip'
 */
export const cancelTrip = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: cancelTrip.url(options),
    method: 'post',
})

cancelTrip.definition = {
    methods: ["post"],
    url: '/api/customer/cancel-trip',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\CustomerController::cancelTrip
 * @see app/Http/Controllers/CustomerController.php:158
 * @route '/api/customer/cancel-trip'
 */
cancelTrip.url = (options?: RouteQueryOptions) => {
    return cancelTrip.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\CustomerController::cancelTrip
 * @see app/Http/Controllers/CustomerController.php:158
 * @route '/api/customer/cancel-trip'
 */
cancelTrip.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: cancelTrip.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\CustomerController::cancelTrip
 * @see app/Http/Controllers/CustomerController.php:158
 * @route '/api/customer/cancel-trip'
 */
    const cancelTripForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: cancelTrip.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\CustomerController::cancelTrip
 * @see app/Http/Controllers/CustomerController.php:158
 * @route '/api/customer/cancel-trip'
 */
        cancelTripForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: cancelTrip.url(options),
            method: 'post',
        })
    
    cancelTrip.form = cancelTripForm
/**
* @see \App\Http\Controllers\CustomerController::getHistory
 * @see app/Http/Controllers/CustomerController.php:224
 * @route '/api/customer/bookings/get-history'
 */
export const getHistory = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getHistory.url(options),
    method: 'get',
})

getHistory.definition = {
    methods: ["get","head"],
    url: '/api/customer/bookings/get-history',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\CustomerController::getHistory
 * @see app/Http/Controllers/CustomerController.php:224
 * @route '/api/customer/bookings/get-history'
 */
getHistory.url = (options?: RouteQueryOptions) => {
    return getHistory.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\CustomerController::getHistory
 * @see app/Http/Controllers/CustomerController.php:224
 * @route '/api/customer/bookings/get-history'
 */
getHistory.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getHistory.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\CustomerController::getHistory
 * @see app/Http/Controllers/CustomerController.php:224
 * @route '/api/customer/bookings/get-history'
 */
getHistory.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: getHistory.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\CustomerController::getHistory
 * @see app/Http/Controllers/CustomerController.php:224
 * @route '/api/customer/bookings/get-history'
 */
    const getHistoryForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: getHistory.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\CustomerController::getHistory
 * @see app/Http/Controllers/CustomerController.php:224
 * @route '/api/customer/bookings/get-history'
 */
        getHistoryForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: getHistory.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\CustomerController::getHistory
 * @see app/Http/Controllers/CustomerController.php:224
 * @route '/api/customer/bookings/get-history'
 */
        getHistoryForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: getHistory.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    getHistory.form = getHistoryForm
/**
* @see \App\Http\Controllers\CustomerController::sendMessage
 * @see app/Http/Controllers/CustomerController.php:237
 * @route '/api/customer/bookings/send-message'
 */
export const sendMessage = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sendMessage.url(options),
    method: 'post',
})

sendMessage.definition = {
    methods: ["post"],
    url: '/api/customer/bookings/send-message',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\CustomerController::sendMessage
 * @see app/Http/Controllers/CustomerController.php:237
 * @route '/api/customer/bookings/send-message'
 */
sendMessage.url = (options?: RouteQueryOptions) => {
    return sendMessage.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\CustomerController::sendMessage
 * @see app/Http/Controllers/CustomerController.php:237
 * @route '/api/customer/bookings/send-message'
 */
sendMessage.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sendMessage.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\CustomerController::sendMessage
 * @see app/Http/Controllers/CustomerController.php:237
 * @route '/api/customer/bookings/send-message'
 */
    const sendMessageForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: sendMessage.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\CustomerController::sendMessage
 * @see app/Http/Controllers/CustomerController.php:237
 * @route '/api/customer/bookings/send-message'
 */
        sendMessageForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: sendMessage.url(options),
            method: 'post',
        })
    
    sendMessage.form = sendMessageForm
const customer = {
    verifyLogin: Object.assign(verifyLogin, verifyLogin),
createBooking: Object.assign(createBooking, createBooking),
cancelBooking: Object.assign(cancelBooking, cancelBooking),
cancelTrip: Object.assign(cancelTrip, cancelTrip),
getHistory: Object.assign(getHistory, getHistory),
sendMessage: Object.assign(sendMessage, sendMessage),
}

export default customer