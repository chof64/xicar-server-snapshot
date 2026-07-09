import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\CustomerAccountController::verifyLogin
 * @see app/Http/Controllers/CustomerAccountController.php:74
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
 * @see app/Http/Controllers/CustomerAccountController.php:74
 * @route '/api/customer/verify-login'
 */
verifyLogin.url = (options?: RouteQueryOptions) => {
    return verifyLogin.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\CustomerAccountController::verifyLogin
 * @see app/Http/Controllers/CustomerAccountController.php:74
 * @route '/api/customer/verify-login'
 */
verifyLogin.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: verifyLogin.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\CustomerAccountController::verifyLogin
 * @see app/Http/Controllers/CustomerAccountController.php:74
 * @route '/api/customer/verify-login'
 */
    const verifyLoginForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: verifyLogin.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\CustomerAccountController::verifyLogin
 * @see app/Http/Controllers/CustomerAccountController.php:74
 * @route '/api/customer/verify-login'
 */
        verifyLoginForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: verifyLogin.url(options),
            method: 'post',
        })
    
    verifyLogin.form = verifyLoginForm
/**
* @see \App\Http\Controllers\CustomerAccountController::createUserAccount
 * @see app/Http/Controllers/CustomerAccountController.php:16
 * @route '/api/create-user-account'
 */
export const createUserAccount = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: createUserAccount.url(options),
    method: 'post',
})

createUserAccount.definition = {
    methods: ["post"],
    url: '/api/create-user-account',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\CustomerAccountController::createUserAccount
 * @see app/Http/Controllers/CustomerAccountController.php:16
 * @route '/api/create-user-account'
 */
createUserAccount.url = (options?: RouteQueryOptions) => {
    return createUserAccount.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\CustomerAccountController::createUserAccount
 * @see app/Http/Controllers/CustomerAccountController.php:16
 * @route '/api/create-user-account'
 */
createUserAccount.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: createUserAccount.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\CustomerAccountController::createUserAccount
 * @see app/Http/Controllers/CustomerAccountController.php:16
 * @route '/api/create-user-account'
 */
    const createUserAccountForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: createUserAccount.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\CustomerAccountController::createUserAccount
 * @see app/Http/Controllers/CustomerAccountController.php:16
 * @route '/api/create-user-account'
 */
        createUserAccountForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: createUserAccount.url(options),
            method: 'post',
        })
    
    createUserAccount.form = createUserAccountForm
const CustomerAccountController = { verifyLogin, createUserAccount }

export default CustomerAccountController