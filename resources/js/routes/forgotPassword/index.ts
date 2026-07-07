import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../wayfinder'
import otp from './otp'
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
const forgotPassword = {
    otp: Object.assign(otp, otp),
changePassword: Object.assign(changePassword, changePassword),
}

export default forgotPassword