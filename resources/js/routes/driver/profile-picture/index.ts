import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\DriverAccountController::signed
 * @see app/Http/Controllers/DriverAccountController.php:255
 * @route '/api/driver/{driverID}/get-public-profile-picture'
 */
export const signed = (args: { driverID: string | number } | [driverID: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: signed.url(args, options),
    method: 'get',
})

signed.definition = {
    methods: ["get","head"],
    url: '/api/driver/{driverID}/get-public-profile-picture',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\DriverAccountController::signed
 * @see app/Http/Controllers/DriverAccountController.php:255
 * @route '/api/driver/{driverID}/get-public-profile-picture'
 */
signed.url = (args: { driverID: string | number } | [driverID: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { driverID: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    driverID: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        driverID: args.driverID,
                }

    return signed.definition.url
            .replace('{driverID}', parsedArgs.driverID.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverAccountController::signed
 * @see app/Http/Controllers/DriverAccountController.php:255
 * @route '/api/driver/{driverID}/get-public-profile-picture'
 */
signed.get = (args: { driverID: string | number } | [driverID: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: signed.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\DriverAccountController::signed
 * @see app/Http/Controllers/DriverAccountController.php:255
 * @route '/api/driver/{driverID}/get-public-profile-picture'
 */
signed.head = (args: { driverID: string | number } | [driverID: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: signed.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\DriverAccountController::signed
 * @see app/Http/Controllers/DriverAccountController.php:255
 * @route '/api/driver/{driverID}/get-public-profile-picture'
 */
    const signedForm = (args: { driverID: string | number } | [driverID: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: signed.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\DriverAccountController::signed
 * @see app/Http/Controllers/DriverAccountController.php:255
 * @route '/api/driver/{driverID}/get-public-profile-picture'
 */
        signedForm.get = (args: { driverID: string | number } | [driverID: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: signed.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\DriverAccountController::signed
 * @see app/Http/Controllers/DriverAccountController.php:255
 * @route '/api/driver/{driverID}/get-public-profile-picture'
 */
        signedForm.head = (args: { driverID: string | number } | [driverID: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: signed.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    signed.form = signedForm
const profilePicture = {
    signed: Object.assign(signed, signed),
}

export default profilePicture