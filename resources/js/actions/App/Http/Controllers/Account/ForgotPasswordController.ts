import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Account\ForgotPasswordController::sendOTP
 * @see app/Http/Controllers/Account/ForgotPasswordController.php:17
 * @route '/api/forgot-password/otp/send'
 */
export const sendOTP = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sendOTP.url(options),
    method: 'post',
})

sendOTP.definition = {
    methods: ["post"],
    url: '/api/forgot-password/otp/send',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Account\ForgotPasswordController::sendOTP
 * @see app/Http/Controllers/Account/ForgotPasswordController.php:17
 * @route '/api/forgot-password/otp/send'
 */
sendOTP.url = (options?: RouteQueryOptions) => {
    return sendOTP.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Account\ForgotPasswordController::sendOTP
 * @see app/Http/Controllers/Account/ForgotPasswordController.php:17
 * @route '/api/forgot-password/otp/send'
 */
sendOTP.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sendOTP.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Account\ForgotPasswordController::sendOTP
 * @see app/Http/Controllers/Account/ForgotPasswordController.php:17
 * @route '/api/forgot-password/otp/send'
 */
    const sendOTPForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: sendOTP.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Account\ForgotPasswordController::sendOTP
 * @see app/Http/Controllers/Account/ForgotPasswordController.php:17
 * @route '/api/forgot-password/otp/send'
 */
        sendOTPForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: sendOTP.url(options),
            method: 'post',
        })
    
    sendOTP.form = sendOTPForm
/**
* @see \App\Http\Controllers\Account\ForgotPasswordController::verifyOTP
 * @see app/Http/Controllers/Account/ForgotPasswordController.php:62
 * @route '/api/forgot-password/otp/verify'
 */
export const verifyOTP = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: verifyOTP.url(options),
    method: 'post',
})

verifyOTP.definition = {
    methods: ["post"],
    url: '/api/forgot-password/otp/verify',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Account\ForgotPasswordController::verifyOTP
 * @see app/Http/Controllers/Account/ForgotPasswordController.php:62
 * @route '/api/forgot-password/otp/verify'
 */
verifyOTP.url = (options?: RouteQueryOptions) => {
    return verifyOTP.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Account\ForgotPasswordController::verifyOTP
 * @see app/Http/Controllers/Account/ForgotPasswordController.php:62
 * @route '/api/forgot-password/otp/verify'
 */
verifyOTP.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: verifyOTP.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Account\ForgotPasswordController::verifyOTP
 * @see app/Http/Controllers/Account/ForgotPasswordController.php:62
 * @route '/api/forgot-password/otp/verify'
 */
    const verifyOTPForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: verifyOTP.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Account\ForgotPasswordController::verifyOTP
 * @see app/Http/Controllers/Account/ForgotPasswordController.php:62
 * @route '/api/forgot-password/otp/verify'
 */
        verifyOTPForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: verifyOTP.url(options),
            method: 'post',
        })
    
    verifyOTP.form = verifyOTPForm
/**
* @see \App\Http\Controllers\Account\ForgotPasswordController::changePassword
 * @see app/Http/Controllers/Account/ForgotPasswordController.php:108
 * @route '/api/forgot-password/change-password'
 */
export const changePassword = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: changePassword.url(options),
    method: 'post',
})

changePassword.definition = {
    methods: ["post"],
    url: '/api/forgot-password/change-password',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Account\ForgotPasswordController::changePassword
 * @see app/Http/Controllers/Account/ForgotPasswordController.php:108
 * @route '/api/forgot-password/change-password'
 */
changePassword.url = (options?: RouteQueryOptions) => {
    return changePassword.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Account\ForgotPasswordController::changePassword
 * @see app/Http/Controllers/Account/ForgotPasswordController.php:108
 * @route '/api/forgot-password/change-password'
 */
changePassword.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: changePassword.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Account\ForgotPasswordController::changePassword
 * @see app/Http/Controllers/Account/ForgotPasswordController.php:108
 * @route '/api/forgot-password/change-password'
 */
    const changePasswordForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: changePassword.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Account\ForgotPasswordController::changePassword
 * @see app/Http/Controllers/Account/ForgotPasswordController.php:108
 * @route '/api/forgot-password/change-password'
 */
        changePasswordForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: changePassword.url(options),
            method: 'post',
        })
    
    changePassword.form = changePasswordForm
const ForgotPasswordController = { sendOTP, verifyOTP, changePassword }

export default ForgotPasswordController