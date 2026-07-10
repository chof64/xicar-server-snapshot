import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\DriverRegistrationsController::index
* @see app/Http/Controllers/DriverRegistrationsController.php:20
* @route '/admin/driver/registration'
*/
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/admin/driver/registration',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\DriverRegistrationsController::index
* @see app/Http/Controllers/DriverRegistrationsController.php:20
* @route '/admin/driver/registration'
*/
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverRegistrationsController::index
* @see app/Http/Controllers/DriverRegistrationsController.php:20
* @route '/admin/driver/registration'
*/
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\DriverRegistrationsController::index
* @see app/Http/Controllers/DriverRegistrationsController.php:20
* @route '/admin/driver/registration'
*/
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\DriverRegistrationsController::index
* @see app/Http/Controllers/DriverRegistrationsController.php:20
* @route '/admin/driver/registration'
*/
const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\DriverRegistrationsController::index
* @see app/Http/Controllers/DriverRegistrationsController.php:20
* @route '/admin/driver/registration'
*/
indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\DriverRegistrationsController::index
* @see app/Http/Controllers/DriverRegistrationsController.php:20
* @route '/admin/driver/registration'
*/
indexForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url({
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

index.form = indexForm

/**
* @see \App\Http\Controllers\DriverRegistrationsController::show
* @see app/Http/Controllers/DriverRegistrationsController.php:63
* @route '/admin/driver/registration/{uid}'
*/
export const show = (args: { uid: string | number } | [uid: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/admin/driver/registration/{uid}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\DriverRegistrationsController::show
* @see app/Http/Controllers/DriverRegistrationsController.php:63
* @route '/admin/driver/registration/{uid}'
*/
show.url = (args: { uid: string | number } | [uid: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return show.definition.url
            .replace('{uid}', parsedArgs.uid.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverRegistrationsController::show
* @see app/Http/Controllers/DriverRegistrationsController.php:63
* @route '/admin/driver/registration/{uid}'
*/
show.get = (args: { uid: string | number } | [uid: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\DriverRegistrationsController::show
* @see app/Http/Controllers/DriverRegistrationsController.php:63
* @route '/admin/driver/registration/{uid}'
*/
show.head = (args: { uid: string | number } | [uid: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\DriverRegistrationsController::show
* @see app/Http/Controllers/DriverRegistrationsController.php:63
* @route '/admin/driver/registration/{uid}'
*/
const showForm = (args: { uid: string | number } | [uid: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: show.url(args, options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\DriverRegistrationsController::show
* @see app/Http/Controllers/DriverRegistrationsController.php:63
* @route '/admin/driver/registration/{uid}'
*/
showForm.get = (args: { uid: string | number } | [uid: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: show.url(args, options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\DriverRegistrationsController::show
* @see app/Http/Controllers/DriverRegistrationsController.php:63
* @route '/admin/driver/registration/{uid}'
*/
showForm.head = (args: { uid: string | number } | [uid: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: show.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

show.form = showForm

/**
* @see \App\Http\Controllers\DriverRegistrationsController::updateStatus
* @see app/Http/Controllers/DriverRegistrationsController.php:197
* @route '/admin/driver/registration/{uid}/status'
*/
export const updateStatus = (args: { uid: string | number } | [uid: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: updateStatus.url(args, options),
    method: 'patch',
})

updateStatus.definition = {
    methods: ["patch"],
    url: '/admin/driver/registration/{uid}/status',
} satisfies RouteDefinition<["patch"]>

/**
* @see \App\Http\Controllers\DriverRegistrationsController::updateStatus
* @see app/Http/Controllers/DriverRegistrationsController.php:197
* @route '/admin/driver/registration/{uid}/status'
*/
updateStatus.url = (args: { uid: string | number } | [uid: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return updateStatus.definition.url
            .replace('{uid}', parsedArgs.uid.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverRegistrationsController::updateStatus
* @see app/Http/Controllers/DriverRegistrationsController.php:197
* @route '/admin/driver/registration/{uid}/status'
*/
updateStatus.patch = (args: { uid: string | number } | [uid: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: updateStatus.url(args, options),
    method: 'patch',
})

/**
* @see \App\Http\Controllers\DriverRegistrationsController::updateStatus
* @see app/Http/Controllers/DriverRegistrationsController.php:197
* @route '/admin/driver/registration/{uid}/status'
*/
const updateStatusForm = (args: { uid: string | number } | [uid: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: updateStatus.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PATCH',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \App\Http\Controllers\DriverRegistrationsController::updateStatus
* @see app/Http/Controllers/DriverRegistrationsController.php:197
* @route '/admin/driver/registration/{uid}/status'
*/
updateStatusForm.patch = (args: { uid: string | number } | [uid: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: updateStatus.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PATCH',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

updateStatus.form = updateStatusForm

/**
* @see \App\Http\Controllers\DriverRegistrationsController::viewAttachment
* @see app/Http/Controllers/DriverRegistrationsController.php:181
* @route '/admin/driver/registration/attachment/{id}'
*/
export const viewAttachment = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: viewAttachment.url(args, options),
    method: 'get',
})

viewAttachment.definition = {
    methods: ["get","head"],
    url: '/admin/driver/registration/attachment/{id}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\DriverRegistrationsController::viewAttachment
* @see app/Http/Controllers/DriverRegistrationsController.php:181
* @route '/admin/driver/registration/attachment/{id}'
*/
viewAttachment.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { id: args }
    }

    if (Array.isArray(args)) {
        args = {
            id: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        id: args.id,
    }

    return viewAttachment.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverRegistrationsController::viewAttachment
* @see app/Http/Controllers/DriverRegistrationsController.php:181
* @route '/admin/driver/registration/attachment/{id}'
*/
viewAttachment.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: viewAttachment.url(args, options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\DriverRegistrationsController::viewAttachment
* @see app/Http/Controllers/DriverRegistrationsController.php:181
* @route '/admin/driver/registration/attachment/{id}'
*/
viewAttachment.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: viewAttachment.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\DriverRegistrationsController::viewAttachment
* @see app/Http/Controllers/DriverRegistrationsController.php:181
* @route '/admin/driver/registration/attachment/{id}'
*/
const viewAttachmentForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: viewAttachment.url(args, options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\DriverRegistrationsController::viewAttachment
* @see app/Http/Controllers/DriverRegistrationsController.php:181
* @route '/admin/driver/registration/attachment/{id}'
*/
viewAttachmentForm.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: viewAttachment.url(args, options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\DriverRegistrationsController::viewAttachment
* @see app/Http/Controllers/DriverRegistrationsController.php:181
* @route '/admin/driver/registration/attachment/{id}'
*/
viewAttachmentForm.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: viewAttachment.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

viewAttachment.form = viewAttachmentForm

/**
* @see \App\Http\Controllers\DriverRegistrationsController::updateDetails
* @see app/Http/Controllers/DriverRegistrationsController.php:243
* @route '/admin/driver/registration/{uid}/update-details'
*/
export const updateDetails = (args: { uid: string | number } | [uid: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: updateDetails.url(args, options),
    method: 'patch',
})

updateDetails.definition = {
    methods: ["patch"],
    url: '/admin/driver/registration/{uid}/update-details',
} satisfies RouteDefinition<["patch"]>

/**
* @see \App\Http\Controllers\DriverRegistrationsController::updateDetails
* @see app/Http/Controllers/DriverRegistrationsController.php:243
* @route '/admin/driver/registration/{uid}/update-details'
*/
updateDetails.url = (args: { uid: string | number } | [uid: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return updateDetails.definition.url
            .replace('{uid}', parsedArgs.uid.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverRegistrationsController::updateDetails
* @see app/Http/Controllers/DriverRegistrationsController.php:243
* @route '/admin/driver/registration/{uid}/update-details'
*/
updateDetails.patch = (args: { uid: string | number } | [uid: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: updateDetails.url(args, options),
    method: 'patch',
})

/**
* @see \App\Http\Controllers\DriverRegistrationsController::updateDetails
* @see app/Http/Controllers/DriverRegistrationsController.php:243
* @route '/admin/driver/registration/{uid}/update-details'
*/
const updateDetailsForm = (args: { uid: string | number } | [uid: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: updateDetails.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PATCH',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \App\Http\Controllers\DriverRegistrationsController::updateDetails
* @see app/Http/Controllers/DriverRegistrationsController.php:243
* @route '/admin/driver/registration/{uid}/update-details'
*/
updateDetailsForm.patch = (args: { uid: string | number } | [uid: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: updateDetails.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PATCH',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

updateDetails.form = updateDetailsForm

/**
* @see \App\Http\Controllers\DriverRegistrationsController::suspend
* @see app/Http/Controllers/DriverRegistrationsController.php:290
* @route '/admin/driver/registration/{uid}/suspend'
*/
export const suspend = (args: { uid: string | number } | [uid: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: suspend.url(args, options),
    method: 'post',
})

suspend.definition = {
    methods: ["post"],
    url: '/admin/driver/registration/{uid}/suspend',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\DriverRegistrationsController::suspend
* @see app/Http/Controllers/DriverRegistrationsController.php:290
* @route '/admin/driver/registration/{uid}/suspend'
*/
suspend.url = (args: { uid: string | number } | [uid: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return suspend.definition.url
            .replace('{uid}', parsedArgs.uid.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverRegistrationsController::suspend
* @see app/Http/Controllers/DriverRegistrationsController.php:290
* @route '/admin/driver/registration/{uid}/suspend'
*/
suspend.post = (args: { uid: string | number } | [uid: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: suspend.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\DriverRegistrationsController::suspend
* @see app/Http/Controllers/DriverRegistrationsController.php:290
* @route '/admin/driver/registration/{uid}/suspend'
*/
const suspendForm = (args: { uid: string | number } | [uid: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: suspend.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\DriverRegistrationsController::suspend
* @see app/Http/Controllers/DriverRegistrationsController.php:290
* @route '/admin/driver/registration/{uid}/suspend'
*/
suspendForm.post = (args: { uid: string | number } | [uid: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: suspend.url(args, options),
    method: 'post',
})

suspend.form = suspendForm

/**
* @see \App\Http\Controllers\DriverRegistrationsController::unsuspend
* @see app/Http/Controllers/DriverRegistrationsController.php:334
* @route '/admin/driver/registration/{uid}/unsuspend'
*/
export const unsuspend = (args: { uid: string | number } | [uid: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: unsuspend.url(args, options),
    method: 'post',
})

unsuspend.definition = {
    methods: ["post"],
    url: '/admin/driver/registration/{uid}/unsuspend',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\DriverRegistrationsController::unsuspend
* @see app/Http/Controllers/DriverRegistrationsController.php:334
* @route '/admin/driver/registration/{uid}/unsuspend'
*/
unsuspend.url = (args: { uid: string | number } | [uid: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return unsuspend.definition.url
            .replace('{uid}', parsedArgs.uid.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverRegistrationsController::unsuspend
* @see app/Http/Controllers/DriverRegistrationsController.php:334
* @route '/admin/driver/registration/{uid}/unsuspend'
*/
unsuspend.post = (args: { uid: string | number } | [uid: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: unsuspend.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\DriverRegistrationsController::unsuspend
* @see app/Http/Controllers/DriverRegistrationsController.php:334
* @route '/admin/driver/registration/{uid}/unsuspend'
*/
const unsuspendForm = (args: { uid: string | number } | [uid: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: unsuspend.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\DriverRegistrationsController::unsuspend
* @see app/Http/Controllers/DriverRegistrationsController.php:334
* @route '/admin/driver/registration/{uid}/unsuspend'
*/
unsuspendForm.post = (args: { uid: string | number } | [uid: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: unsuspend.url(args, options),
    method: 'post',
})

unsuspend.form = unsuspendForm

/**
* @see \App\Http\Controllers\DriverRegistrationsController::resolveAppeal
* @see app/Http/Controllers/DriverRegistrationsController.php:348
* @route '/admin/driver/registration/{uid}/appeal/resolve'
*/
export const resolveAppeal = (args: { uid: string | number } | [uid: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: resolveAppeal.url(args, options),
    method: 'post',
})

resolveAppeal.definition = {
    methods: ["post"],
    url: '/admin/driver/registration/{uid}/appeal/resolve',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\DriverRegistrationsController::resolveAppeal
* @see app/Http/Controllers/DriverRegistrationsController.php:348
* @route '/admin/driver/registration/{uid}/appeal/resolve'
*/
resolveAppeal.url = (args: { uid: string | number } | [uid: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return resolveAppeal.definition.url
            .replace('{uid}', parsedArgs.uid.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverRegistrationsController::resolveAppeal
* @see app/Http/Controllers/DriverRegistrationsController.php:348
* @route '/admin/driver/registration/{uid}/appeal/resolve'
*/
resolveAppeal.post = (args: { uid: string | number } | [uid: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: resolveAppeal.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\DriverRegistrationsController::resolveAppeal
* @see app/Http/Controllers/DriverRegistrationsController.php:348
* @route '/admin/driver/registration/{uid}/appeal/resolve'
*/
const resolveAppealForm = (args: { uid: string | number } | [uid: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: resolveAppeal.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\DriverRegistrationsController::resolveAppeal
* @see app/Http/Controllers/DriverRegistrationsController.php:348
* @route '/admin/driver/registration/{uid}/appeal/resolve'
*/
resolveAppealForm.post = (args: { uid: string | number } | [uid: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: resolveAppeal.url(args, options),
    method: 'post',
})

resolveAppeal.form = resolveAppealForm

/**
* @see \App\Http\Controllers\DriverRegistrationsController::reportsIndex
* @see app/Http/Controllers/DriverRegistrationsController.php:372
* @route '/admin/reports'
*/
export const reportsIndex = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: reportsIndex.url(options),
    method: 'get',
})

reportsIndex.definition = {
    methods: ["get","head"],
    url: '/admin/reports',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\DriverRegistrationsController::reportsIndex
* @see app/Http/Controllers/DriverRegistrationsController.php:372
* @route '/admin/reports'
*/
reportsIndex.url = (options?: RouteQueryOptions) => {
    return reportsIndex.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverRegistrationsController::reportsIndex
* @see app/Http/Controllers/DriverRegistrationsController.php:372
* @route '/admin/reports'
*/
reportsIndex.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: reportsIndex.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\DriverRegistrationsController::reportsIndex
* @see app/Http/Controllers/DriverRegistrationsController.php:372
* @route '/admin/reports'
*/
reportsIndex.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: reportsIndex.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\DriverRegistrationsController::reportsIndex
* @see app/Http/Controllers/DriverRegistrationsController.php:372
* @route '/admin/reports'
*/
const reportsIndexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: reportsIndex.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\DriverRegistrationsController::reportsIndex
* @see app/Http/Controllers/DriverRegistrationsController.php:372
* @route '/admin/reports'
*/
reportsIndexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: reportsIndex.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\DriverRegistrationsController::reportsIndex
* @see app/Http/Controllers/DriverRegistrationsController.php:372
* @route '/admin/reports'
*/
reportsIndexForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: reportsIndex.url({
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

reportsIndex.form = reportsIndexForm

/**
* @see \App\Http\Controllers\DriverRegistrationsController::tracking
* @see app/Http/Controllers/DriverRegistrationsController.php:414
* @route '/admin/driver/tracking'
*/
export const tracking = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: tracking.url(options),
    method: 'get',
})

tracking.definition = {
    methods: ["get","head"],
    url: '/admin/driver/tracking',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\DriverRegistrationsController::tracking
* @see app/Http/Controllers/DriverRegistrationsController.php:414
* @route '/admin/driver/tracking'
*/
tracking.url = (options?: RouteQueryOptions) => {
    return tracking.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverRegistrationsController::tracking
* @see app/Http/Controllers/DriverRegistrationsController.php:414
* @route '/admin/driver/tracking'
*/
tracking.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: tracking.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\DriverRegistrationsController::tracking
* @see app/Http/Controllers/DriverRegistrationsController.php:414
* @route '/admin/driver/tracking'
*/
tracking.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: tracking.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\DriverRegistrationsController::tracking
* @see app/Http/Controllers/DriverRegistrationsController.php:414
* @route '/admin/driver/tracking'
*/
const trackingForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: tracking.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\DriverRegistrationsController::tracking
* @see app/Http/Controllers/DriverRegistrationsController.php:414
* @route '/admin/driver/tracking'
*/
trackingForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: tracking.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\DriverRegistrationsController::tracking
* @see app/Http/Controllers/DriverRegistrationsController.php:414
* @route '/admin/driver/tracking'
*/
trackingForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: tracking.url({
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

tracking.form = trackingForm

/**
* @see \App\Http\Controllers\DriverRegistrationsController::trackingData
* @see app/Http/Controllers/DriverRegistrationsController.php:419
* @route '/admin/driver/tracking/data'
*/
export const trackingData = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: trackingData.url(options),
    method: 'get',
})

trackingData.definition = {
    methods: ["get","head"],
    url: '/admin/driver/tracking/data',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\DriverRegistrationsController::trackingData
* @see app/Http/Controllers/DriverRegistrationsController.php:419
* @route '/admin/driver/tracking/data'
*/
trackingData.url = (options?: RouteQueryOptions) => {
    return trackingData.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverRegistrationsController::trackingData
* @see app/Http/Controllers/DriverRegistrationsController.php:419
* @route '/admin/driver/tracking/data'
*/
trackingData.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: trackingData.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\DriverRegistrationsController::trackingData
* @see app/Http/Controllers/DriverRegistrationsController.php:419
* @route '/admin/driver/tracking/data'
*/
trackingData.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: trackingData.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\DriverRegistrationsController::trackingData
* @see app/Http/Controllers/DriverRegistrationsController.php:419
* @route '/admin/driver/tracking/data'
*/
const trackingDataForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: trackingData.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\DriverRegistrationsController::trackingData
* @see app/Http/Controllers/DriverRegistrationsController.php:419
* @route '/admin/driver/tracking/data'
*/
trackingDataForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: trackingData.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\DriverRegistrationsController::trackingData
* @see app/Http/Controllers/DriverRegistrationsController.php:419
* @route '/admin/driver/tracking/data'
*/
trackingDataForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: trackingData.url({
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

trackingData.form = trackingDataForm

const DriverRegistrationsController = { index, show, updateStatus, viewAttachment, updateDetails, suspend, unsuspend, resolveAppeal, reportsIndex, tracking, trackingData }

export default DriverRegistrationsController