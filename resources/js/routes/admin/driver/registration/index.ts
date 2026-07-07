import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../wayfinder'
import appeal from './appeal'
/**
* @see \App\Http\Controllers\DriverRegistrationsController::index
 * @see app/Http/Controllers/DriverRegistrationsController.php:15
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
 * @see app/Http/Controllers/DriverRegistrationsController.php:15
 * @route '/admin/driver/registration'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverRegistrationsController::index
 * @see app/Http/Controllers/DriverRegistrationsController.php:15
 * @route '/admin/driver/registration'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\DriverRegistrationsController::index
 * @see app/Http/Controllers/DriverRegistrationsController.php:15
 * @route '/admin/driver/registration'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\DriverRegistrationsController::index
 * @see app/Http/Controllers/DriverRegistrationsController.php:15
 * @route '/admin/driver/registration'
 */
    const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\DriverRegistrationsController::index
 * @see app/Http/Controllers/DriverRegistrationsController.php:15
 * @route '/admin/driver/registration'
 */
        indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\DriverRegistrationsController::index
 * @see app/Http/Controllers/DriverRegistrationsController.php:15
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
 * @see app/Http/Controllers/DriverRegistrationsController.php:58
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
 * @see app/Http/Controllers/DriverRegistrationsController.php:58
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
 * @see app/Http/Controllers/DriverRegistrationsController.php:58
 * @route '/admin/driver/registration/{uid}'
 */
show.get = (args: { uid: string | number } | [uid: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\DriverRegistrationsController::show
 * @see app/Http/Controllers/DriverRegistrationsController.php:58
 * @route '/admin/driver/registration/{uid}'
 */
show.head = (args: { uid: string | number } | [uid: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\DriverRegistrationsController::show
 * @see app/Http/Controllers/DriverRegistrationsController.php:58
 * @route '/admin/driver/registration/{uid}'
 */
    const showForm = (args: { uid: string | number } | [uid: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: show.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\DriverRegistrationsController::show
 * @see app/Http/Controllers/DriverRegistrationsController.php:58
 * @route '/admin/driver/registration/{uid}'
 */
        showForm.get = (args: { uid: string | number } | [uid: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\DriverRegistrationsController::show
 * @see app/Http/Controllers/DriverRegistrationsController.php:58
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
 * @see app/Http/Controllers/DriverRegistrationsController.php:189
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
 * @see app/Http/Controllers/DriverRegistrationsController.php:189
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
 * @see app/Http/Controllers/DriverRegistrationsController.php:189
 * @route '/admin/driver/registration/{uid}/status'
 */
updateStatus.patch = (args: { uid: string | number } | [uid: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: updateStatus.url(args, options),
    method: 'patch',
})

    /**
* @see \App\Http\Controllers\DriverRegistrationsController::updateStatus
 * @see app/Http/Controllers/DriverRegistrationsController.php:189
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
 * @see app/Http/Controllers/DriverRegistrationsController.php:189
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
* @see \App\Http\Controllers\DriverRegistrationsController::attachment
 * @see app/Http/Controllers/DriverRegistrationsController.php:173
 * @route '/admin/driver/registration/attachment/{id}'
 */
export const attachment = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: attachment.url(args, options),
    method: 'get',
})

attachment.definition = {
    methods: ["get","head"],
    url: '/admin/driver/registration/attachment/{id}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\DriverRegistrationsController::attachment
 * @see app/Http/Controllers/DriverRegistrationsController.php:173
 * @route '/admin/driver/registration/attachment/{id}'
 */
attachment.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return attachment.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverRegistrationsController::attachment
 * @see app/Http/Controllers/DriverRegistrationsController.php:173
 * @route '/admin/driver/registration/attachment/{id}'
 */
attachment.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: attachment.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\DriverRegistrationsController::attachment
 * @see app/Http/Controllers/DriverRegistrationsController.php:173
 * @route '/admin/driver/registration/attachment/{id}'
 */
attachment.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: attachment.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\DriverRegistrationsController::attachment
 * @see app/Http/Controllers/DriverRegistrationsController.php:173
 * @route '/admin/driver/registration/attachment/{id}'
 */
    const attachmentForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: attachment.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\DriverRegistrationsController::attachment
 * @see app/Http/Controllers/DriverRegistrationsController.php:173
 * @route '/admin/driver/registration/attachment/{id}'
 */
        attachmentForm.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: attachment.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\DriverRegistrationsController::attachment
 * @see app/Http/Controllers/DriverRegistrationsController.php:173
 * @route '/admin/driver/registration/attachment/{id}'
 */
        attachmentForm.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: attachment.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    attachment.form = attachmentForm
/**
* @see \App\Http\Controllers\DriverRegistrationsController::updateDetails
 * @see app/Http/Controllers/DriverRegistrationsController.php:206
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
 * @see app/Http/Controllers/DriverRegistrationsController.php:206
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
 * @see app/Http/Controllers/DriverRegistrationsController.php:206
 * @route '/admin/driver/registration/{uid}/update-details'
 */
updateDetails.patch = (args: { uid: string | number } | [uid: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: updateDetails.url(args, options),
    method: 'patch',
})

    /**
* @see \App\Http\Controllers\DriverRegistrationsController::updateDetails
 * @see app/Http/Controllers/DriverRegistrationsController.php:206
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
 * @see app/Http/Controllers/DriverRegistrationsController.php:206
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
 * @see app/Http/Controllers/DriverRegistrationsController.php:253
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
 * @see app/Http/Controllers/DriverRegistrationsController.php:253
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
 * @see app/Http/Controllers/DriverRegistrationsController.php:253
 * @route '/admin/driver/registration/{uid}/suspend'
 */
suspend.post = (args: { uid: string | number } | [uid: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: suspend.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\DriverRegistrationsController::suspend
 * @see app/Http/Controllers/DriverRegistrationsController.php:253
 * @route '/admin/driver/registration/{uid}/suspend'
 */
    const suspendForm = (args: { uid: string | number } | [uid: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: suspend.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\DriverRegistrationsController::suspend
 * @see app/Http/Controllers/DriverRegistrationsController.php:253
 * @route '/admin/driver/registration/{uid}/suspend'
 */
        suspendForm.post = (args: { uid: string | number } | [uid: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: suspend.url(args, options),
            method: 'post',
        })
    
    suspend.form = suspendForm
/**
* @see \App\Http\Controllers\DriverRegistrationsController::unsuspend
 * @see app/Http/Controllers/DriverRegistrationsController.php:297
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
 * @see app/Http/Controllers/DriverRegistrationsController.php:297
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
 * @see app/Http/Controllers/DriverRegistrationsController.php:297
 * @route '/admin/driver/registration/{uid}/unsuspend'
 */
unsuspend.post = (args: { uid: string | number } | [uid: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: unsuspend.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\DriverRegistrationsController::unsuspend
 * @see app/Http/Controllers/DriverRegistrationsController.php:297
 * @route '/admin/driver/registration/{uid}/unsuspend'
 */
    const unsuspendForm = (args: { uid: string | number } | [uid: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: unsuspend.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\DriverRegistrationsController::unsuspend
 * @see app/Http/Controllers/DriverRegistrationsController.php:297
 * @route '/admin/driver/registration/{uid}/unsuspend'
 */
        unsuspendForm.post = (args: { uid: string | number } | [uid: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: unsuspend.url(args, options),
            method: 'post',
        })
    
    unsuspend.form = unsuspendForm
const registration = {
    index: Object.assign(index, index),
show: Object.assign(show, show),
updateStatus: Object.assign(updateStatus, updateStatus),
attachment: Object.assign(attachment, attachment),
updateDetails: Object.assign(updateDetails, updateDetails),
suspend: Object.assign(suspend, suspend),
unsuspend: Object.assign(unsuspend, unsuspend),
appeal: Object.assign(appeal, appeal),
}

export default registration