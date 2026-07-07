import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../../wayfinder'
/**
* @see \App\Http\Controllers\DriverRegistrationsController::resolve
 * @see app/Http/Controllers/DriverRegistrationsController.php:311
 * @route '/admin/driver/registration/{uid}/appeal/resolve'
 */
export const resolve = (args: { uid: string | number } | [uid: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: resolve.url(args, options),
    method: 'post',
})

resolve.definition = {
    methods: ["post"],
    url: '/admin/driver/registration/{uid}/appeal/resolve',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\DriverRegistrationsController::resolve
 * @see app/Http/Controllers/DriverRegistrationsController.php:311
 * @route '/admin/driver/registration/{uid}/appeal/resolve'
 */
resolve.url = (args: { uid: string | number } | [uid: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { uid: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    uid: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        uid: args.uid,
                }

    return resolve.definition.url
            .replace('{uid}', parsedArgs.uid.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverRegistrationsController::resolve
 * @see app/Http/Controllers/DriverRegistrationsController.php:311
 * @route '/admin/driver/registration/{uid}/appeal/resolve'
 */
resolve.post = (args: { uid: string | number } | [uid: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: resolve.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\DriverRegistrationsController::resolve
 * @see app/Http/Controllers/DriverRegistrationsController.php:311
 * @route '/admin/driver/registration/{uid}/appeal/resolve'
 */
    const resolveForm = (args: { uid: string | number } | [uid: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: resolve.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\DriverRegistrationsController::resolve
 * @see app/Http/Controllers/DriverRegistrationsController.php:311
 * @route '/admin/driver/registration/{uid}/appeal/resolve'
 */
        resolveForm.post = (args: { uid: string | number } | [uid: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: resolve.url(args, options),
            method: 'post',
        })
    
    resolve.form = resolveForm
const appeal = {
    resolve: Object.assign(resolve, resolve),
}

export default appeal