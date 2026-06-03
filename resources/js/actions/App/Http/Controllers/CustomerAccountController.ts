import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\CustomerAccountController::createUserAccount
 * @see app/Http/Controllers/CustomerAccountController.php:14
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
 * @see app/Http/Controllers/CustomerAccountController.php:14
 * @route '/api/create-user-account'
 */
createUserAccount.url = (options?: RouteQueryOptions) => {
    return createUserAccount.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\CustomerAccountController::createUserAccount
 * @see app/Http/Controllers/CustomerAccountController.php:14
 * @route '/api/create-user-account'
 */
createUserAccount.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: createUserAccount.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\CustomerAccountController::createUserAccount
 * @see app/Http/Controllers/CustomerAccountController.php:14
 * @route '/api/create-user-account'
 */
    const createUserAccountForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: createUserAccount.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\CustomerAccountController::createUserAccount
 * @see app/Http/Controllers/CustomerAccountController.php:14
 * @route '/api/create-user-account'
 */
        createUserAccountForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: createUserAccount.url(options),
            method: 'post',
        })
    
    createUserAccount.form = createUserAccountForm
const CustomerAccountController = { createUserAccount }

export default CustomerAccountController