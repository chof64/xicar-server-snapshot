import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../wayfinder'
/**
* @see \App\Http\Controllers\CustomerController::createBooking
 * @see app/Http/Controllers/CustomerController.php:18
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
 * @see app/Http/Controllers/CustomerController.php:18
 * @route '/api/customer/create-booking'
 */
createBooking.url = (options?: RouteQueryOptions) => {
    return createBooking.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\CustomerController::createBooking
 * @see app/Http/Controllers/CustomerController.php:18
 * @route '/api/customer/create-booking'
 */
createBooking.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: createBooking.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\CustomerController::createBooking
 * @see app/Http/Controllers/CustomerController.php:18
 * @route '/api/customer/create-booking'
 */
    const createBookingForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: createBooking.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\CustomerController::createBooking
 * @see app/Http/Controllers/CustomerController.php:18
 * @route '/api/customer/create-booking'
 */
        createBookingForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: createBooking.url(options),
            method: 'post',
        })
    
    createBooking.form = createBookingForm
/**
* @see \App\Http\Controllers\CustomerController::cancelBooking
 * @see app/Http/Controllers/CustomerController.php:80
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
 * @see app/Http/Controllers/CustomerController.php:80
 * @route '/api/customer/cancel-booking'
 */
cancelBooking.url = (options?: RouteQueryOptions) => {
    return cancelBooking.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\CustomerController::cancelBooking
 * @see app/Http/Controllers/CustomerController.php:80
 * @route '/api/customer/cancel-booking'
 */
cancelBooking.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: cancelBooking.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\CustomerController::cancelBooking
 * @see app/Http/Controllers/CustomerController.php:80
 * @route '/api/customer/cancel-booking'
 */
    const cancelBookingForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: cancelBooking.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\CustomerController::cancelBooking
 * @see app/Http/Controllers/CustomerController.php:80
 * @route '/api/customer/cancel-booking'
 */
        cancelBookingForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: cancelBooking.url(options),
            method: 'post',
        })
    
    cancelBooking.form = cancelBookingForm
/**
* @see \App\Http\Controllers\CustomerController::cancelTrip
 * @see app/Http/Controllers/CustomerController.php:142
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
 * @see app/Http/Controllers/CustomerController.php:142
 * @route '/api/customer/cancel-trip'
 */
cancelTrip.url = (options?: RouteQueryOptions) => {
    return cancelTrip.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\CustomerController::cancelTrip
 * @see app/Http/Controllers/CustomerController.php:142
 * @route '/api/customer/cancel-trip'
 */
cancelTrip.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: cancelTrip.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\CustomerController::cancelTrip
 * @see app/Http/Controllers/CustomerController.php:142
 * @route '/api/customer/cancel-trip'
 */
    const cancelTripForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: cancelTrip.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\CustomerController::cancelTrip
 * @see app/Http/Controllers/CustomerController.php:142
 * @route '/api/customer/cancel-trip'
 */
        cancelTripForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: cancelTrip.url(options),
            method: 'post',
        })
    
    cancelTrip.form = cancelTripForm
/**
* @see \App\Http\Controllers\CustomerController::sendMessage
 * @see app/Http/Controllers/CustomerController.php:0
 * @route '/api/customer/sendMessage'
 */
export const sendMessage = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: sendMessage.url(options),
    method: 'get',
})

sendMessage.definition = {
    methods: ["get","head"],
    url: '/api/customer/sendMessage',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\CustomerController::sendMessage
 * @see app/Http/Controllers/CustomerController.php:0
 * @route '/api/customer/sendMessage'
 */
sendMessage.url = (options?: RouteQueryOptions) => {
    return sendMessage.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\CustomerController::sendMessage
 * @see app/Http/Controllers/CustomerController.php:0
 * @route '/api/customer/sendMessage'
 */
sendMessage.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: sendMessage.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\CustomerController::sendMessage
 * @see app/Http/Controllers/CustomerController.php:0
 * @route '/api/customer/sendMessage'
 */
sendMessage.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: sendMessage.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\CustomerController::sendMessage
 * @see app/Http/Controllers/CustomerController.php:0
 * @route '/api/customer/sendMessage'
 */
    const sendMessageForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: sendMessage.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\CustomerController::sendMessage
 * @see app/Http/Controllers/CustomerController.php:0
 * @route '/api/customer/sendMessage'
 */
        sendMessageForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: sendMessage.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\CustomerController::sendMessage
 * @see app/Http/Controllers/CustomerController.php:0
 * @route '/api/customer/sendMessage'
 */
        sendMessageForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: sendMessage.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    sendMessage.form = sendMessageForm
const customer = {
    createBooking: Object.assign(createBooking, createBooking),
cancelBooking: Object.assign(cancelBooking, cancelBooking),
cancelTrip: Object.assign(cancelTrip, cancelTrip),
sendMessage: Object.assign(sendMessage, sendMessage),
}

export default customer