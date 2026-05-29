import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\AccountController::createUserAccount
 * @see app/Http/Controllers/AccountController.php:17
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
* @see \App\Http\Controllers\AccountController::createUserAccount
 * @see app/Http/Controllers/AccountController.php:17
 * @route '/api/create-user-account'
 */
createUserAccount.url = (options?: RouteQueryOptions) => {
    return createUserAccount.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\AccountController::createUserAccount
 * @see app/Http/Controllers/AccountController.php:17
 * @route '/api/create-user-account'
 */
createUserAccount.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: createUserAccount.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\AccountController::createUserAccount
 * @see app/Http/Controllers/AccountController.php:17
 * @route '/api/create-user-account'
 */
    const createUserAccountForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: createUserAccount.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\AccountController::createUserAccount
 * @see app/Http/Controllers/AccountController.php:17
 * @route '/api/create-user-account'
 */
        createUserAccountForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: createUserAccount.url(options),
            method: 'post',
        })
    
    createUserAccount.form = createUserAccountForm
/**
* @see \App\Http\Controllers\AccountController::createDriverAccount
 * @see app/Http/Controllers/AccountController.php:71
 * @route '/api/create-driver-account'
 */
export const createDriverAccount = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: createDriverAccount.url(options),
    method: 'post',
})

createDriverAccount.definition = {
    methods: ["post"],
    url: '/api/create-driver-account',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\AccountController::createDriverAccount
 * @see app/Http/Controllers/AccountController.php:71
 * @route '/api/create-driver-account'
 */
createDriverAccount.url = (options?: RouteQueryOptions) => {
    return createDriverAccount.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\AccountController::createDriverAccount
 * @see app/Http/Controllers/AccountController.php:71
 * @route '/api/create-driver-account'
 */
createDriverAccount.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: createDriverAccount.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\AccountController::createDriverAccount
 * @see app/Http/Controllers/AccountController.php:71
 * @route '/api/create-driver-account'
 */
    const createDriverAccountForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: createDriverAccount.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\AccountController::createDriverAccount
 * @see app/Http/Controllers/AccountController.php:71
 * @route '/api/create-driver-account'
 */
        createDriverAccountForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: createDriverAccount.url(options),
            method: 'post',
        })
    
    createDriverAccount.form = createDriverAccountForm
const AccountController = { createUserAccount, createDriverAccount }

export default AccountController