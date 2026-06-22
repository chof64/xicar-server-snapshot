import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\CustomerController::createBooking
 * @see app/Http/Controllers/CustomerController.php:25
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
 * @see app/Http/Controllers/CustomerController.php:25
 * @route '/api/customer/create-booking'
 */
createBooking.url = (options?: RouteQueryOptions) => {
    return createBooking.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\CustomerController::createBooking
 * @see app/Http/Controllers/CustomerController.php:25
 * @route '/api/customer/create-booking'
 */
createBooking.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: createBooking.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\CustomerController::createBooking
 * @see app/Http/Controllers/CustomerController.php:25
 * @route '/api/customer/create-booking'
 */
    const createBookingForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: createBooking.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\CustomerController::createBooking
 * @see app/Http/Controllers/CustomerController.php:25
 * @route '/api/customer/create-booking'
 */
        createBookingForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: createBooking.url(options),
            method: 'post',
        })
    
    createBooking.form = createBookingForm
/**
* @see \App\Http\Controllers\CustomerController::cancelBooking
 * @see app/Http/Controllers/CustomerController.php:97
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
 * @see app/Http/Controllers/CustomerController.php:97
 * @route '/api/customer/cancel-booking'
 */
cancelBooking.url = (options?: RouteQueryOptions) => {
    return cancelBooking.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\CustomerController::cancelBooking
 * @see app/Http/Controllers/CustomerController.php:97
 * @route '/api/customer/cancel-booking'
 */
cancelBooking.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: cancelBooking.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\CustomerController::cancelBooking
 * @see app/Http/Controllers/CustomerController.php:97
 * @route '/api/customer/cancel-booking'
 */
    const cancelBookingForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: cancelBooking.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\CustomerController::cancelBooking
 * @see app/Http/Controllers/CustomerController.php:97
 * @route '/api/customer/cancel-booking'
 */
        cancelBookingForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: cancelBooking.url(options),
            method: 'post',
        })
    
    cancelBooking.form = cancelBookingForm
/**
* @see \App\Http\Controllers\CustomerController::cancelTrip
 * @see app/Http/Controllers/CustomerController.php:161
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
 * @see app/Http/Controllers/CustomerController.php:161
 * @route '/api/customer/cancel-trip'
 */
cancelTrip.url = (options?: RouteQueryOptions) => {
    return cancelTrip.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\CustomerController::cancelTrip
 * @see app/Http/Controllers/CustomerController.php:161
 * @route '/api/customer/cancel-trip'
 */
cancelTrip.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: cancelTrip.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\CustomerController::cancelTrip
 * @see app/Http/Controllers/CustomerController.php:161
 * @route '/api/customer/cancel-trip'
 */
    const cancelTripForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: cancelTrip.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\CustomerController::cancelTrip
 * @see app/Http/Controllers/CustomerController.php:161
 * @route '/api/customer/cancel-trip'
 */
        cancelTripForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: cancelTrip.url(options),
            method: 'post',
        })
    
    cancelTrip.form = cancelTripForm
/**
* @see \App\Http\Controllers\CustomerController::getBookingHistory
 * @see app/Http/Controllers/CustomerController.php:227
 * @route '/api/customer/bookings/get-history'
 */
export const getBookingHistory = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getBookingHistory.url(options),
    method: 'get',
})

getBookingHistory.definition = {
    methods: ["get","head"],
    url: '/api/customer/bookings/get-history',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\CustomerController::getBookingHistory
 * @see app/Http/Controllers/CustomerController.php:227
 * @route '/api/customer/bookings/get-history'
 */
getBookingHistory.url = (options?: RouteQueryOptions) => {
    return getBookingHistory.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\CustomerController::getBookingHistory
 * @see app/Http/Controllers/CustomerController.php:227
 * @route '/api/customer/bookings/get-history'
 */
getBookingHistory.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getBookingHistory.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\CustomerController::getBookingHistory
 * @see app/Http/Controllers/CustomerController.php:227
 * @route '/api/customer/bookings/get-history'
 */
getBookingHistory.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: getBookingHistory.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\CustomerController::getBookingHistory
 * @see app/Http/Controllers/CustomerController.php:227
 * @route '/api/customer/bookings/get-history'
 */
    const getBookingHistoryForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: getBookingHistory.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\CustomerController::getBookingHistory
 * @see app/Http/Controllers/CustomerController.php:227
 * @route '/api/customer/bookings/get-history'
 */
        getBookingHistoryForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: getBookingHistory.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\CustomerController::getBookingHistory
 * @see app/Http/Controllers/CustomerController.php:227
 * @route '/api/customer/bookings/get-history'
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
* @see \App\Http\Controllers\CustomerController::sendMessage
 * @see app/Http/Controllers/CustomerController.php:280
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
 * @see app/Http/Controllers/CustomerController.php:280
 * @route '/api/customer/bookings/send-message'
 */
sendMessage.url = (options?: RouteQueryOptions) => {
    return sendMessage.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\CustomerController::sendMessage
 * @see app/Http/Controllers/CustomerController.php:280
 * @route '/api/customer/bookings/send-message'
 */
sendMessage.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sendMessage.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\CustomerController::sendMessage
 * @see app/Http/Controllers/CustomerController.php:280
 * @route '/api/customer/bookings/send-message'
 */
    const sendMessageForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: sendMessage.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\CustomerController::sendMessage
 * @see app/Http/Controllers/CustomerController.php:280
 * @route '/api/customer/bookings/send-message'
 */
        sendMessageForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: sendMessage.url(options),
            method: 'post',
        })
    
    sendMessage.form = sendMessageForm
/**
* @see \App\Http\Controllers\CustomerController::submitBookingReport
 * @see app/Http/Controllers/CustomerController.php:242
 * @route '/api/customer/bookings/submit-report'
 */
export const submitBookingReport = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: submitBookingReport.url(options),
    method: 'post',
})

submitBookingReport.definition = {
    methods: ["post"],
    url: '/api/customer/bookings/submit-report',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\CustomerController::submitBookingReport
 * @see app/Http/Controllers/CustomerController.php:242
 * @route '/api/customer/bookings/submit-report'
 */
submitBookingReport.url = (options?: RouteQueryOptions) => {
    return submitBookingReport.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\CustomerController::submitBookingReport
 * @see app/Http/Controllers/CustomerController.php:242
 * @route '/api/customer/bookings/submit-report'
 */
submitBookingReport.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: submitBookingReport.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\CustomerController::submitBookingReport
 * @see app/Http/Controllers/CustomerController.php:242
 * @route '/api/customer/bookings/submit-report'
 */
    const submitBookingReportForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: submitBookingReport.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\CustomerController::submitBookingReport
 * @see app/Http/Controllers/CustomerController.php:242
 * @route '/api/customer/bookings/submit-report'
 */
        submitBookingReportForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: submitBookingReport.url(options),
            method: 'post',
        })
    
    submitBookingReport.form = submitBookingReportForm
/**
* @see \App\Http\Controllers\CustomerController::submitBookingRating
 * @see app/Http/Controllers/CustomerController.php:306
 * @route '/api/customer/bookings/{bookingID}/submit-rating'
 */
export const submitBookingRating = (args: { bookingID: string | number } | [bookingID: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: submitBookingRating.url(args, options),
    method: 'post',
})

submitBookingRating.definition = {
    methods: ["post"],
    url: '/api/customer/bookings/{bookingID}/submit-rating',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\CustomerController::submitBookingRating
 * @see app/Http/Controllers/CustomerController.php:306
 * @route '/api/customer/bookings/{bookingID}/submit-rating'
 */
submitBookingRating.url = (args: { bookingID: string | number } | [bookingID: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return submitBookingRating.definition.url
            .replace('{bookingID}', parsedArgs.bookingID.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\CustomerController::submitBookingRating
 * @see app/Http/Controllers/CustomerController.php:306
 * @route '/api/customer/bookings/{bookingID}/submit-rating'
 */
submitBookingRating.post = (args: { bookingID: string | number } | [bookingID: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: submitBookingRating.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\CustomerController::submitBookingRating
 * @see app/Http/Controllers/CustomerController.php:306
 * @route '/api/customer/bookings/{bookingID}/submit-rating'
 */
    const submitBookingRatingForm = (args: { bookingID: string | number } | [bookingID: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: submitBookingRating.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\CustomerController::submitBookingRating
 * @see app/Http/Controllers/CustomerController.php:306
 * @route '/api/customer/bookings/{bookingID}/submit-rating'
 */
        submitBookingRatingForm.post = (args: { bookingID: string | number } | [bookingID: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: submitBookingRating.url(args, options),
            method: 'post',
        })
    
    submitBookingRating.form = submitBookingRatingForm
const CustomerController = { createBooking, cancelBooking, cancelTrip, getBookingHistory, sendMessage, submitBookingReport, submitBookingRating }

export default CustomerController