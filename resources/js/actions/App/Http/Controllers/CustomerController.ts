import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\CustomerController::createBooking
 * @see app/Http/Controllers/CustomerController.php:19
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
 * @see app/Http/Controllers/CustomerController.php:19
 * @route '/api/customer/create-booking'
 */
createBooking.url = (options?: RouteQueryOptions) => {
    return createBooking.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\CustomerController::createBooking
 * @see app/Http/Controllers/CustomerController.php:19
 * @route '/api/customer/create-booking'
 */
createBooking.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: createBooking.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\CustomerController::createBooking
 * @see app/Http/Controllers/CustomerController.php:19
 * @route '/api/customer/create-booking'
 */
    const createBookingForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: createBooking.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\CustomerController::createBooking
 * @see app/Http/Controllers/CustomerController.php:19
 * @route '/api/customer/create-booking'
 */
        createBookingForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: createBooking.url(options),
            method: 'post',
        })
    
    createBooking.form = createBookingForm
/**
* @see \App\Http\Controllers\CustomerController::cancelBooking
 * @see app/Http/Controllers/CustomerController.php:82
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
 * @see app/Http/Controllers/CustomerController.php:82
 * @route '/api/customer/cancel-booking'
 */
cancelBooking.url = (options?: RouteQueryOptions) => {
    return cancelBooking.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\CustomerController::cancelBooking
 * @see app/Http/Controllers/CustomerController.php:82
 * @route '/api/customer/cancel-booking'
 */
cancelBooking.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: cancelBooking.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\CustomerController::cancelBooking
 * @see app/Http/Controllers/CustomerController.php:82
 * @route '/api/customer/cancel-booking'
 */
    const cancelBookingForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: cancelBooking.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\CustomerController::cancelBooking
 * @see app/Http/Controllers/CustomerController.php:82
 * @route '/api/customer/cancel-booking'
 */
        cancelBookingForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: cancelBooking.url(options),
            method: 'post',
        })
    
    cancelBooking.form = cancelBookingForm
/**
* @see \App\Http\Controllers\CustomerController::cancelTrip
 * @see app/Http/Controllers/CustomerController.php:144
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
 * @see app/Http/Controllers/CustomerController.php:144
 * @route '/api/customer/cancel-trip'
 */
cancelTrip.url = (options?: RouteQueryOptions) => {
    return cancelTrip.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\CustomerController::cancelTrip
 * @see app/Http/Controllers/CustomerController.php:144
 * @route '/api/customer/cancel-trip'
 */
cancelTrip.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: cancelTrip.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\CustomerController::cancelTrip
 * @see app/Http/Controllers/CustomerController.php:144
 * @route '/api/customer/cancel-trip'
 */
    const cancelTripForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: cancelTrip.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\CustomerController::cancelTrip
 * @see app/Http/Controllers/CustomerController.php:144
 * @route '/api/customer/cancel-trip'
 */
        cancelTripForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: cancelTrip.url(options),
            method: 'post',
        })
    
    cancelTrip.form = cancelTripForm
const CustomerController = { createBooking, cancelBooking, cancelTrip }

export default CustomerController