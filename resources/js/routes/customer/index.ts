import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../wayfinder'
/**
* @see \App\Http\Controllers\CustomerAccountController::getUserInfo
* @see app/Http/Controllers/CustomerAccountController.php:157
* @route '/api/customer/get-user-info'
*/
export const getUserInfo = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getUserInfo.url(options),
    method: 'get',
})

getUserInfo.definition = {
    methods: ["get","head"],
    url: '/api/customer/get-user-info',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\CustomerAccountController::getUserInfo
* @see app/Http/Controllers/CustomerAccountController.php:157
* @route '/api/customer/get-user-info'
*/
getUserInfo.url = (options?: RouteQueryOptions) => {
    return getUserInfo.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\CustomerAccountController::getUserInfo
* @see app/Http/Controllers/CustomerAccountController.php:157
* @route '/api/customer/get-user-info'
*/
getUserInfo.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getUserInfo.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\CustomerAccountController::getUserInfo
* @see app/Http/Controllers/CustomerAccountController.php:157
* @route '/api/customer/get-user-info'
*/
getUserInfo.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: getUserInfo.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\CustomerAccountController::getUserInfo
* @see app/Http/Controllers/CustomerAccountController.php:157
* @route '/api/customer/get-user-info'
*/
const getUserInfoForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: getUserInfo.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\CustomerAccountController::getUserInfo
* @see app/Http/Controllers/CustomerAccountController.php:157
* @route '/api/customer/get-user-info'
*/
getUserInfoForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: getUserInfo.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\CustomerAccountController::getUserInfo
* @see app/Http/Controllers/CustomerAccountController.php:157
* @route '/api/customer/get-user-info'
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
* @see \App\Http\Controllers\CustomerAccountController::updateProfile
* @see app/Http/Controllers/CustomerAccountController.php:78
* @route '/api/customer/update-profile'
*/
export const updateProfile = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: updateProfile.url(options),
    method: 'post',
})

updateProfile.definition = {
    methods: ["post"],
    url: '/api/customer/update-profile',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\CustomerAccountController::updateProfile
* @see app/Http/Controllers/CustomerAccountController.php:78
* @route '/api/customer/update-profile'
*/
updateProfile.url = (options?: RouteQueryOptions) => {
    return updateProfile.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\CustomerAccountController::updateProfile
* @see app/Http/Controllers/CustomerAccountController.php:78
* @route '/api/customer/update-profile'
*/
updateProfile.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: updateProfile.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\CustomerAccountController::updateProfile
* @see app/Http/Controllers/CustomerAccountController.php:78
* @route '/api/customer/update-profile'
*/
const updateProfileForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: updateProfile.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\CustomerAccountController::updateProfile
* @see app/Http/Controllers/CustomerAccountController.php:78
* @route '/api/customer/update-profile'
*/
updateProfileForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: updateProfile.url(options),
    method: 'post',
})

updateProfile.form = updateProfileForm

/**
* @see \App\Http\Controllers\CustomerAccountController::verifyLogin
* @see app/Http/Controllers/CustomerAccountController.php:103
* @route '/api/customer/verify-login'
*/
export const verifyLogin = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: verifyLogin.url(options),
    method: 'post',
})

verifyLogin.definition = {
    methods: ["post"],
    url: '/api/customer/verify-login',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\CustomerAccountController::verifyLogin
* @see app/Http/Controllers/CustomerAccountController.php:103
* @route '/api/customer/verify-login'
*/
verifyLogin.url = (options?: RouteQueryOptions) => {
    return verifyLogin.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\CustomerAccountController::verifyLogin
* @see app/Http/Controllers/CustomerAccountController.php:103
* @route '/api/customer/verify-login'
*/
verifyLogin.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: verifyLogin.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\CustomerAccountController::verifyLogin
* @see app/Http/Controllers/CustomerAccountController.php:103
* @route '/api/customer/verify-login'
*/
const verifyLoginForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: verifyLogin.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\CustomerAccountController::verifyLogin
* @see app/Http/Controllers/CustomerAccountController.php:103
* @route '/api/customer/verify-login'
*/
verifyLoginForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: verifyLogin.url(options),
    method: 'post',
})

verifyLogin.form = verifyLoginForm

/**
* @see \App\Http\Controllers\CustomerController::createBooking
* @see app/Http/Controllers/CustomerController.php:27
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
* @see app/Http/Controllers/CustomerController.php:27
* @route '/api/customer/create-booking'
*/
createBooking.url = (options?: RouteQueryOptions) => {
    return createBooking.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\CustomerController::createBooking
* @see app/Http/Controllers/CustomerController.php:27
* @route '/api/customer/create-booking'
*/
createBooking.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: createBooking.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\CustomerController::createBooking
* @see app/Http/Controllers/CustomerController.php:27
* @route '/api/customer/create-booking'
*/
const createBookingForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: createBooking.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\CustomerController::createBooking
* @see app/Http/Controllers/CustomerController.php:27
* @route '/api/customer/create-booking'
*/
createBookingForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: createBooking.url(options),
    method: 'post',
})

createBooking.form = createBookingForm

/**
* @see \App\Http\Controllers\CustomerController::cancelBooking
* @see app/Http/Controllers/CustomerController.php:99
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
* @see app/Http/Controllers/CustomerController.php:99
* @route '/api/customer/cancel-booking'
*/
cancelBooking.url = (options?: RouteQueryOptions) => {
    return cancelBooking.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\CustomerController::cancelBooking
* @see app/Http/Controllers/CustomerController.php:99
* @route '/api/customer/cancel-booking'
*/
cancelBooking.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: cancelBooking.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\CustomerController::cancelBooking
* @see app/Http/Controllers/CustomerController.php:99
* @route '/api/customer/cancel-booking'
*/
const cancelBookingForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: cancelBooking.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\CustomerController::cancelBooking
* @see app/Http/Controllers/CustomerController.php:99
* @route '/api/customer/cancel-booking'
*/
cancelBookingForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: cancelBooking.url(options),
    method: 'post',
})

cancelBooking.form = cancelBookingForm

/**
* @see \App\Http\Controllers\CustomerController::cancelTrip
* @see app/Http/Controllers/CustomerController.php:182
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
* @see app/Http/Controllers/CustomerController.php:182
* @route '/api/customer/cancel-trip'
*/
cancelTrip.url = (options?: RouteQueryOptions) => {
    return cancelTrip.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\CustomerController::cancelTrip
* @see app/Http/Controllers/CustomerController.php:182
* @route '/api/customer/cancel-trip'
*/
cancelTrip.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: cancelTrip.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\CustomerController::cancelTrip
* @see app/Http/Controllers/CustomerController.php:182
* @route '/api/customer/cancel-trip'
*/
const cancelTripForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: cancelTrip.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\CustomerController::cancelTrip
* @see app/Http/Controllers/CustomerController.php:182
* @route '/api/customer/cancel-trip'
*/
cancelTripForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: cancelTrip.url(options),
    method: 'post',
})

cancelTrip.form = cancelTripForm

/**
* @see \App\Http\Controllers\CustomerController::getHistory
* @see app/Http/Controllers/CustomerController.php:263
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
* @see app/Http/Controllers/CustomerController.php:263
* @route '/api/customer/bookings/get-history'
*/
getHistory.url = (options?: RouteQueryOptions) => {
    return getHistory.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\CustomerController::getHistory
* @see app/Http/Controllers/CustomerController.php:263
* @route '/api/customer/bookings/get-history'
*/
getHistory.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getHistory.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\CustomerController::getHistory
* @see app/Http/Controllers/CustomerController.php:263
* @route '/api/customer/bookings/get-history'
*/
getHistory.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: getHistory.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\CustomerController::getHistory
* @see app/Http/Controllers/CustomerController.php:263
* @route '/api/customer/bookings/get-history'
*/
const getHistoryForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: getHistory.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\CustomerController::getHistory
* @see app/Http/Controllers/CustomerController.php:263
* @route '/api/customer/bookings/get-history'
*/
getHistoryForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: getHistory.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\CustomerController::getHistory
* @see app/Http/Controllers/CustomerController.php:263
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
* @see app/Http/Controllers/CustomerController.php:318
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
* @see app/Http/Controllers/CustomerController.php:318
* @route '/api/customer/bookings/send-message'
*/
sendMessage.url = (options?: RouteQueryOptions) => {
    return sendMessage.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\CustomerController::sendMessage
* @see app/Http/Controllers/CustomerController.php:318
* @route '/api/customer/bookings/send-message'
*/
sendMessage.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sendMessage.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\CustomerController::sendMessage
* @see app/Http/Controllers/CustomerController.php:318
* @route '/api/customer/bookings/send-message'
*/
const sendMessageForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: sendMessage.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\CustomerController::sendMessage
* @see app/Http/Controllers/CustomerController.php:318
* @route '/api/customer/bookings/send-message'
*/
sendMessageForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: sendMessage.url(options),
    method: 'post',
})

sendMessage.form = sendMessageForm

/**
* @see \App\Http\Controllers\CustomerController::submitBookingReport
* @see app/Http/Controllers/CustomerController.php:278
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
* @see app/Http/Controllers/CustomerController.php:278
* @route '/api/customer/bookings/submit-report'
*/
submitBookingReport.url = (options?: RouteQueryOptions) => {
    return submitBookingReport.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\CustomerController::submitBookingReport
* @see app/Http/Controllers/CustomerController.php:278
* @route '/api/customer/bookings/submit-report'
*/
submitBookingReport.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: submitBookingReport.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\CustomerController::submitBookingReport
* @see app/Http/Controllers/CustomerController.php:278
* @route '/api/customer/bookings/submit-report'
*/
const submitBookingReportForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: submitBookingReport.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\CustomerController::submitBookingReport
* @see app/Http/Controllers/CustomerController.php:278
* @route '/api/customer/bookings/submit-report'
*/
submitBookingReportForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: submitBookingReport.url(options),
    method: 'post',
})

submitBookingReport.form = submitBookingReportForm

/**
* @see \App\Http\Controllers\CustomerController::submitBookingRating
* @see app/Http/Controllers/CustomerController.php:344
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
* @see app/Http/Controllers/CustomerController.php:344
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
* @see app/Http/Controllers/CustomerController.php:344
* @route '/api/customer/bookings/{bookingID}/submit-rating'
*/
submitBookingRating.post = (args: { bookingID: string | number } | [bookingID: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: submitBookingRating.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\CustomerController::submitBookingRating
* @see app/Http/Controllers/CustomerController.php:344
* @route '/api/customer/bookings/{bookingID}/submit-rating'
*/
const submitBookingRatingForm = (args: { bookingID: string | number } | [bookingID: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: submitBookingRating.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\CustomerController::submitBookingRating
* @see app/Http/Controllers/CustomerController.php:344
* @route '/api/customer/bookings/{bookingID}/submit-rating'
*/
submitBookingRatingForm.post = (args: { bookingID: string | number } | [bookingID: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: submitBookingRating.url(args, options),
    method: 'post',
})

submitBookingRating.form = submitBookingRatingForm

const customer = {
    getUserInfo: Object.assign(getUserInfo, getUserInfo),
    updateProfile: Object.assign(updateProfile, updateProfile),
    verifyLogin: Object.assign(verifyLogin, verifyLogin),
    createBooking: Object.assign(createBooking, createBooking),
    cancelBooking: Object.assign(cancelBooking, cancelBooking),
    cancelTrip: Object.assign(cancelTrip, cancelTrip),
    getHistory: Object.assign(getHistory, getHistory),
    sendMessage: Object.assign(sendMessage, sendMessage),
    submitBookingReport: Object.assign(submitBookingReport, submitBookingReport),
    submitBookingRating: Object.assign(submitBookingRating, submitBookingRating),
}

export default customer