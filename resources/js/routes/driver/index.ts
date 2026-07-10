import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../wayfinder'
import profilePicture from './profile-picture'
/**
* @see \App\Http\Controllers\DriverAccountController::verifyLogin
 * @see app/Http/Controllers/DriverAccountController.php:196
 * @route '/api/driver/verify-login'
 */
export const verifyLogin = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: verifyLogin.url(options),
    method: 'post',
})

verifyLogin.definition = {
    methods: ["post"],
    url: '/api/driver/verify-login',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\DriverAccountController::verifyLogin
 * @see app/Http/Controllers/DriverAccountController.php:196
 * @route '/api/driver/verify-login'
 */
verifyLogin.url = (options?: RouteQueryOptions) => {
    return verifyLogin.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverAccountController::verifyLogin
 * @see app/Http/Controllers/DriverAccountController.php:196
 * @route '/api/driver/verify-login'
 */
verifyLogin.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: verifyLogin.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\DriverAccountController::verifyLogin
 * @see app/Http/Controllers/DriverAccountController.php:196
 * @route '/api/driver/verify-login'
 */
    const verifyLoginForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: verifyLogin.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\DriverAccountController::verifyLogin
 * @see app/Http/Controllers/DriverAccountController.php:196
 * @route '/api/driver/verify-login'
 */
        verifyLoginForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: verifyLogin.url(options),
            method: 'post',
        })
    
    verifyLogin.form = verifyLoginForm
/**
* @see \App\Http\Controllers\DriverAccountController::createProfile
 * @see app/Http/Controllers/DriverAccountController.php:23
 * @route '/api/driver/create-profile'
 */
export const createProfile = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: createProfile.url(options),
    method: 'post',
})

createProfile.definition = {
    methods: ["post"],
    url: '/api/driver/create-profile',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\DriverAccountController::createProfile
 * @see app/Http/Controllers/DriverAccountController.php:23
 * @route '/api/driver/create-profile'
 */
createProfile.url = (options?: RouteQueryOptions) => {
    return createProfile.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverAccountController::createProfile
 * @see app/Http/Controllers/DriverAccountController.php:23
 * @route '/api/driver/create-profile'
 */
createProfile.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: createProfile.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\DriverAccountController::createProfile
 * @see app/Http/Controllers/DriverAccountController.php:23
 * @route '/api/driver/create-profile'
 */
    const createProfileForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: createProfile.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\DriverAccountController::createProfile
 * @see app/Http/Controllers/DriverAccountController.php:23
 * @route '/api/driver/create-profile'
 */
        createProfileForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: createProfile.url(options),
            method: 'post',
        })
    
    createProfile.form = createProfileForm
/**
* @see \App\Http\Controllers\DriverAccountController::appeal
 * @see app/Http/Controllers/DriverAccountController.php:502
 * @route '/api/driver/appeal'
 */
export const appeal = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: appeal.url(options),
    method: 'post',
})

appeal.definition = {
    methods: ["post"],
    url: '/api/driver/appeal',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\DriverAccountController::appeal
 * @see app/Http/Controllers/DriverAccountController.php:502
 * @route '/api/driver/appeal'
 */
appeal.url = (options?: RouteQueryOptions) => {
    return appeal.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverAccountController::appeal
 * @see app/Http/Controllers/DriverAccountController.php:502
 * @route '/api/driver/appeal'
 */
appeal.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: appeal.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\DriverAccountController::appeal
 * @see app/Http/Controllers/DriverAccountController.php:502
 * @route '/api/driver/appeal'
 */
    const appealForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: appeal.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\DriverAccountController::appeal
 * @see app/Http/Controllers/DriverAccountController.php:502
 * @route '/api/driver/appeal'
 */
        appealForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: appeal.url(options),
            method: 'post',
        })
    
    appeal.form = appealForm
/**
* @see \App\Http\Controllers\DriverAccountController::getProfileCard
 * @see app/Http/Controllers/DriverAccountController.php:91
 * @route '/api/driver/get-profile-card'
 */
export const getProfileCard = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getProfileCard.url(options),
    method: 'get',
})

getProfileCard.definition = {
    methods: ["get","head"],
    url: '/api/driver/get-profile-card',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\DriverAccountController::getProfileCard
 * @see app/Http/Controllers/DriverAccountController.php:91
 * @route '/api/driver/get-profile-card'
 */
getProfileCard.url = (options?: RouteQueryOptions) => {
    return getProfileCard.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverAccountController::getProfileCard
 * @see app/Http/Controllers/DriverAccountController.php:91
 * @route '/api/driver/get-profile-card'
 */
getProfileCard.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getProfileCard.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\DriverAccountController::getProfileCard
 * @see app/Http/Controllers/DriverAccountController.php:91
 * @route '/api/driver/get-profile-card'
 */
getProfileCard.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: getProfileCard.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\DriverAccountController::getProfileCard
 * @see app/Http/Controllers/DriverAccountController.php:91
 * @route '/api/driver/get-profile-card'
 */
    const getProfileCardForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: getProfileCard.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\DriverAccountController::getProfileCard
 * @see app/Http/Controllers/DriverAccountController.php:91
 * @route '/api/driver/get-profile-card'
 */
        getProfileCardForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: getProfileCard.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\DriverAccountController::getProfileCard
 * @see app/Http/Controllers/DriverAccountController.php:91
 * @route '/api/driver/get-profile-card'
 */
        getProfileCardForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: getProfileCard.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    getProfileCard.form = getProfileCardForm
/**
* @see \App\Http\Controllers\DriverAccountController::getUserInfo
 * @see app/Http/Controllers/DriverAccountController.php:112
 * @route '/api/driver/get-user-info'
 */
export const getUserInfo = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getUserInfo.url(options),
    method: 'get',
})

getUserInfo.definition = {
    methods: ["get","head"],
    url: '/api/driver/get-user-info',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\DriverAccountController::getUserInfo
 * @see app/Http/Controllers/DriverAccountController.php:112
 * @route '/api/driver/get-user-info'
 */
getUserInfo.url = (options?: RouteQueryOptions) => {
    return getUserInfo.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverAccountController::getUserInfo
 * @see app/Http/Controllers/DriverAccountController.php:112
 * @route '/api/driver/get-user-info'
 */
getUserInfo.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getUserInfo.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\DriverAccountController::getUserInfo
 * @see app/Http/Controllers/DriverAccountController.php:112
 * @route '/api/driver/get-user-info'
 */
getUserInfo.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: getUserInfo.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\DriverAccountController::getUserInfo
 * @see app/Http/Controllers/DriverAccountController.php:112
 * @route '/api/driver/get-user-info'
 */
    const getUserInfoForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: getUserInfo.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\DriverAccountController::getUserInfo
 * @see app/Http/Controllers/DriverAccountController.php:112
 * @route '/api/driver/get-user-info'
 */
        getUserInfoForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: getUserInfo.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\DriverAccountController::getUserInfo
 * @see app/Http/Controllers/DriverAccountController.php:112
 * @route '/api/driver/get-user-info'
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
* @see \App\Http\Controllers\DriverAccountController::suspensionStatus
 * @see app/Http/Controllers/DriverAccountController.php:234
 * @route '/api/driver/suspension-status'
 */
export const suspensionStatus = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: suspensionStatus.url(options),
    method: 'get',
})

suspensionStatus.definition = {
    methods: ["get","head"],
    url: '/api/driver/suspension-status',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\DriverAccountController::suspensionStatus
 * @see app/Http/Controllers/DriverAccountController.php:234
 * @route '/api/driver/suspension-status'
 */
suspensionStatus.url = (options?: RouteQueryOptions) => {
    return suspensionStatus.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverAccountController::suspensionStatus
 * @see app/Http/Controllers/DriverAccountController.php:234
 * @route '/api/driver/suspension-status'
 */
suspensionStatus.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: suspensionStatus.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\DriverAccountController::suspensionStatus
 * @see app/Http/Controllers/DriverAccountController.php:234
 * @route '/api/driver/suspension-status'
 */
suspensionStatus.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: suspensionStatus.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\DriverAccountController::suspensionStatus
 * @see app/Http/Controllers/DriverAccountController.php:234
 * @route '/api/driver/suspension-status'
 */
    const suspensionStatusForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: suspensionStatus.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\DriverAccountController::suspensionStatus
 * @see app/Http/Controllers/DriverAccountController.php:234
 * @route '/api/driver/suspension-status'
 */
        suspensionStatusForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: suspensionStatus.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\DriverAccountController::suspensionStatus
 * @see app/Http/Controllers/DriverAccountController.php:234
 * @route '/api/driver/suspension-status'
 */
        suspensionStatusForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: suspensionStatus.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    suspensionStatus.form = suspensionStatusForm
/**
* @see \App\Http\Controllers\DriverAccountController::getProfilePicture
 * @see app/Http/Controllers/DriverAccountController.php:268
 * @route '/api/driver/get-profile-picture'
 */
export const getProfilePicture = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getProfilePicture.url(options),
    method: 'get',
})

getProfilePicture.definition = {
    methods: ["get","head"],
    url: '/api/driver/get-profile-picture',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\DriverAccountController::getProfilePicture
 * @see app/Http/Controllers/DriverAccountController.php:268
 * @route '/api/driver/get-profile-picture'
 */
getProfilePicture.url = (options?: RouteQueryOptions) => {
    return getProfilePicture.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverAccountController::getProfilePicture
 * @see app/Http/Controllers/DriverAccountController.php:268
 * @route '/api/driver/get-profile-picture'
 */
getProfilePicture.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getProfilePicture.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\DriverAccountController::getProfilePicture
 * @see app/Http/Controllers/DriverAccountController.php:268
 * @route '/api/driver/get-profile-picture'
 */
getProfilePicture.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: getProfilePicture.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\DriverAccountController::getProfilePicture
 * @see app/Http/Controllers/DriverAccountController.php:268
 * @route '/api/driver/get-profile-picture'
 */
    const getProfilePictureForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: getProfilePicture.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\DriverAccountController::getProfilePicture
 * @see app/Http/Controllers/DriverAccountController.php:268
 * @route '/api/driver/get-profile-picture'
 */
        getProfilePictureForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: getProfilePicture.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\DriverAccountController::getProfilePicture
 * @see app/Http/Controllers/DriverAccountController.php:268
 * @route '/api/driver/get-profile-picture'
 */
        getProfilePictureForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: getProfilePicture.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    getProfilePicture.form = getProfilePictureForm
/**
* @see \App\Http\Controllers\DriverAccountController::getDriverLicense
 * @see app/Http/Controllers/DriverAccountController.php:327
 * @route '/api/driver/get-driver-license'
 */
export const getDriverLicense = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getDriverLicense.url(options),
    method: 'get',
})

getDriverLicense.definition = {
    methods: ["get","head"],
    url: '/api/driver/get-driver-license',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\DriverAccountController::getDriverLicense
 * @see app/Http/Controllers/DriverAccountController.php:327
 * @route '/api/driver/get-driver-license'
 */
getDriverLicense.url = (options?: RouteQueryOptions) => {
    return getDriverLicense.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverAccountController::getDriverLicense
 * @see app/Http/Controllers/DriverAccountController.php:327
 * @route '/api/driver/get-driver-license'
 */
getDriverLicense.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getDriverLicense.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\DriverAccountController::getDriverLicense
 * @see app/Http/Controllers/DriverAccountController.php:327
 * @route '/api/driver/get-driver-license'
 */
getDriverLicense.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: getDriverLicense.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\DriverAccountController::getDriverLicense
 * @see app/Http/Controllers/DriverAccountController.php:327
 * @route '/api/driver/get-driver-license'
 */
    const getDriverLicenseForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: getDriverLicense.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\DriverAccountController::getDriverLicense
 * @see app/Http/Controllers/DriverAccountController.php:327
 * @route '/api/driver/get-driver-license'
 */
        getDriverLicenseForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: getDriverLicense.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\DriverAccountController::getDriverLicense
 * @see app/Http/Controllers/DriverAccountController.php:327
 * @route '/api/driver/get-driver-license'
 */
        getDriverLicenseForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: getDriverLicense.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    getDriverLicense.form = getDriverLicenseForm
/**
* @see \App\Http\Controllers\DriverAccountController::getLicensePlate
 * @see app/Http/Controllers/DriverAccountController.php:362
 * @route '/api/driver/get-license-plate'
 */
export const getLicensePlate = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getLicensePlate.url(options),
    method: 'get',
})

getLicensePlate.definition = {
    methods: ["get","head"],
    url: '/api/driver/get-license-plate',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\DriverAccountController::getLicensePlate
 * @see app/Http/Controllers/DriverAccountController.php:362
 * @route '/api/driver/get-license-plate'
 */
getLicensePlate.url = (options?: RouteQueryOptions) => {
    return getLicensePlate.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverAccountController::getLicensePlate
 * @see app/Http/Controllers/DriverAccountController.php:362
 * @route '/api/driver/get-license-plate'
 */
getLicensePlate.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getLicensePlate.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\DriverAccountController::getLicensePlate
 * @see app/Http/Controllers/DriverAccountController.php:362
 * @route '/api/driver/get-license-plate'
 */
getLicensePlate.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: getLicensePlate.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\DriverAccountController::getLicensePlate
 * @see app/Http/Controllers/DriverAccountController.php:362
 * @route '/api/driver/get-license-plate'
 */
    const getLicensePlateForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: getLicensePlate.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\DriverAccountController::getLicensePlate
 * @see app/Http/Controllers/DriverAccountController.php:362
 * @route '/api/driver/get-license-plate'
 */
        getLicensePlateForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: getLicensePlate.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\DriverAccountController::getLicensePlate
 * @see app/Http/Controllers/DriverAccountController.php:362
 * @route '/api/driver/get-license-plate'
 */
        getLicensePlateForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: getLicensePlate.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    getLicensePlate.form = getLicensePlateForm
/**
* @see \App\Http\Controllers\DriverAccountController::getVehiclePhoto
 * @see app/Http/Controllers/DriverAccountController.php:397
 * @route '/api/driver/get-vehicle-photo'
 */
export const getVehiclePhoto = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getVehiclePhoto.url(options),
    method: 'get',
})

getVehiclePhoto.definition = {
    methods: ["get","head"],
    url: '/api/driver/get-vehicle-photo',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\DriverAccountController::getVehiclePhoto
 * @see app/Http/Controllers/DriverAccountController.php:397
 * @route '/api/driver/get-vehicle-photo'
 */
getVehiclePhoto.url = (options?: RouteQueryOptions) => {
    return getVehiclePhoto.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverAccountController::getVehiclePhoto
 * @see app/Http/Controllers/DriverAccountController.php:397
 * @route '/api/driver/get-vehicle-photo'
 */
getVehiclePhoto.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getVehiclePhoto.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\DriverAccountController::getVehiclePhoto
 * @see app/Http/Controllers/DriverAccountController.php:397
 * @route '/api/driver/get-vehicle-photo'
 */
getVehiclePhoto.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: getVehiclePhoto.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\DriverAccountController::getVehiclePhoto
 * @see app/Http/Controllers/DriverAccountController.php:397
 * @route '/api/driver/get-vehicle-photo'
 */
    const getVehiclePhotoForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: getVehiclePhoto.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\DriverAccountController::getVehiclePhoto
 * @see app/Http/Controllers/DriverAccountController.php:397
 * @route '/api/driver/get-vehicle-photo'
 */
        getVehiclePhotoForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: getVehiclePhoto.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\DriverAccountController::getVehiclePhoto
 * @see app/Http/Controllers/DriverAccountController.php:397
 * @route '/api/driver/get-vehicle-photo'
 */
        getVehiclePhotoForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: getVehiclePhoto.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    getVehiclePhoto.form = getVehiclePhotoForm
/**
* @see \App\Http\Controllers\DriverAccountController::getLtfrbFranchise
 * @see app/Http/Controllers/DriverAccountController.php:432
 * @route '/api/driver/get-ltfrb-franchise'
 */
export const getLtfrbFranchise = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getLtfrbFranchise.url(options),
    method: 'get',
})

getLtfrbFranchise.definition = {
    methods: ["get","head"],
    url: '/api/driver/get-ltfrb-franchise',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\DriverAccountController::getLtfrbFranchise
 * @see app/Http/Controllers/DriverAccountController.php:432
 * @route '/api/driver/get-ltfrb-franchise'
 */
getLtfrbFranchise.url = (options?: RouteQueryOptions) => {
    return getLtfrbFranchise.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverAccountController::getLtfrbFranchise
 * @see app/Http/Controllers/DriverAccountController.php:432
 * @route '/api/driver/get-ltfrb-franchise'
 */
getLtfrbFranchise.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getLtfrbFranchise.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\DriverAccountController::getLtfrbFranchise
 * @see app/Http/Controllers/DriverAccountController.php:432
 * @route '/api/driver/get-ltfrb-franchise'
 */
getLtfrbFranchise.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: getLtfrbFranchise.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\DriverAccountController::getLtfrbFranchise
 * @see app/Http/Controllers/DriverAccountController.php:432
 * @route '/api/driver/get-ltfrb-franchise'
 */
    const getLtfrbFranchiseForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: getLtfrbFranchise.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\DriverAccountController::getLtfrbFranchise
 * @see app/Http/Controllers/DriverAccountController.php:432
 * @route '/api/driver/get-ltfrb-franchise'
 */
        getLtfrbFranchiseForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: getLtfrbFranchise.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\DriverAccountController::getLtfrbFranchise
 * @see app/Http/Controllers/DriverAccountController.php:432
 * @route '/api/driver/get-ltfrb-franchise'
 */
        getLtfrbFranchiseForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: getLtfrbFranchise.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    getLtfrbFranchise.form = getLtfrbFranchiseForm
/**
* @see \App\Http\Controllers\DriverAccountController::getOrcr
 * @see app/Http/Controllers/DriverAccountController.php:467
 * @route '/api/driver/get-orcr'
 */
export const getOrcr = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getOrcr.url(options),
    method: 'get',
})

getOrcr.definition = {
    methods: ["get","head"],
    url: '/api/driver/get-orcr',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\DriverAccountController::getOrcr
 * @see app/Http/Controllers/DriverAccountController.php:467
 * @route '/api/driver/get-orcr'
 */
getOrcr.url = (options?: RouteQueryOptions) => {
    return getOrcr.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverAccountController::getOrcr
 * @see app/Http/Controllers/DriverAccountController.php:467
 * @route '/api/driver/get-orcr'
 */
getOrcr.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getOrcr.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\DriverAccountController::getOrcr
 * @see app/Http/Controllers/DriverAccountController.php:467
 * @route '/api/driver/get-orcr'
 */
getOrcr.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: getOrcr.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\DriverAccountController::getOrcr
 * @see app/Http/Controllers/DriverAccountController.php:467
 * @route '/api/driver/get-orcr'
 */
    const getOrcrForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: getOrcr.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\DriverAccountController::getOrcr
 * @see app/Http/Controllers/DriverAccountController.php:467
 * @route '/api/driver/get-orcr'
 */
        getOrcrForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: getOrcr.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\DriverAccountController::getOrcr
 * @see app/Http/Controllers/DriverAccountController.php:467
 * @route '/api/driver/get-orcr'
 */
        getOrcrForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: getOrcr.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    getOrcr.form = getOrcrForm
/**
* @see \App\Http\Controllers\DriverController::getBookingHistory
 * @see app/Http/Controllers/DriverController.php:547
 * @route '/api/driver/bookings/get-history'
 */
export const getBookingHistory = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getBookingHistory.url(options),
    method: 'get',
})

getBookingHistory.definition = {
    methods: ["get","head"],
    url: '/api/driver/bookings/get-history',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\DriverController::getBookingHistory
 * @see app/Http/Controllers/DriverController.php:547
 * @route '/api/driver/bookings/get-history'
 */
getBookingHistory.url = (options?: RouteQueryOptions) => {
    return getBookingHistory.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverController::getBookingHistory
 * @see app/Http/Controllers/DriverController.php:547
 * @route '/api/driver/bookings/get-history'
 */
getBookingHistory.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getBookingHistory.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\DriverController::getBookingHistory
 * @see app/Http/Controllers/DriverController.php:547
 * @route '/api/driver/bookings/get-history'
 */
getBookingHistory.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: getBookingHistory.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\DriverController::getBookingHistory
 * @see app/Http/Controllers/DriverController.php:547
 * @route '/api/driver/bookings/get-history'
 */
    const getBookingHistoryForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: getBookingHistory.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\DriverController::getBookingHistory
 * @see app/Http/Controllers/DriverController.php:547
 * @route '/api/driver/bookings/get-history'
 */
        getBookingHistoryForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: getBookingHistory.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\DriverController::getBookingHistory
 * @see app/Http/Controllers/DriverController.php:547
 * @route '/api/driver/bookings/get-history'
 */
        getBookingHistoryForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: getBookingHistory.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    getBookingHistory.form = getBookingHistoryForm
/**
* @see \App\Http\Controllers\DriverController::goOnline
 * @see app/Http/Controllers/DriverController.php:31
 * @route '/api/driver/go-online'
 */
export const goOnline = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: goOnline.url(options),
    method: 'post',
})

goOnline.definition = {
    methods: ["post"],
    url: '/api/driver/go-online',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\DriverController::goOnline
 * @see app/Http/Controllers/DriverController.php:31
 * @route '/api/driver/go-online'
 */
goOnline.url = (options?: RouteQueryOptions) => {
    return goOnline.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverController::goOnline
 * @see app/Http/Controllers/DriverController.php:31
 * @route '/api/driver/go-online'
 */
goOnline.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: goOnline.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\DriverController::goOnline
 * @see app/Http/Controllers/DriverController.php:31
 * @route '/api/driver/go-online'
 */
    const goOnlineForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: goOnline.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\DriverController::goOnline
 * @see app/Http/Controllers/DriverController.php:31
 * @route '/api/driver/go-online'
 */
        goOnlineForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: goOnline.url(options),
            method: 'post',
        })
    
    goOnline.form = goOnlineForm
/**
* @see \App\Http\Controllers\DriverController::goOffline
 * @see app/Http/Controllers/DriverController.php:89
 * @route '/api/driver/go-offline'
 */
export const goOffline = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: goOffline.url(options),
    method: 'post',
})

goOffline.definition = {
    methods: ["post"],
    url: '/api/driver/go-offline',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\DriverController::goOffline
 * @see app/Http/Controllers/DriverController.php:89
 * @route '/api/driver/go-offline'
 */
goOffline.url = (options?: RouteQueryOptions) => {
    return goOffline.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverController::goOffline
 * @see app/Http/Controllers/DriverController.php:89
 * @route '/api/driver/go-offline'
 */
goOffline.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: goOffline.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\DriverController::goOffline
 * @see app/Http/Controllers/DriverController.php:89
 * @route '/api/driver/go-offline'
 */
    const goOfflineForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: goOffline.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\DriverController::goOffline
 * @see app/Http/Controllers/DriverController.php:89
 * @route '/api/driver/go-offline'
 */
        goOfflineForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: goOffline.url(options),
            method: 'post',
        })
    
    goOffline.form = goOfflineForm
/**
* @see \App\Http\Controllers\DriverController::updateLocation
 * @see app/Http/Controllers/DriverController.php:131
 * @route '/api/driver/update-location'
 */
export const updateLocation = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: updateLocation.url(options),
    method: 'post',
})

updateLocation.definition = {
    methods: ["post"],
    url: '/api/driver/update-location',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\DriverController::updateLocation
 * @see app/Http/Controllers/DriverController.php:131
 * @route '/api/driver/update-location'
 */
updateLocation.url = (options?: RouteQueryOptions) => {
    return updateLocation.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverController::updateLocation
 * @see app/Http/Controllers/DriverController.php:131
 * @route '/api/driver/update-location'
 */
updateLocation.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: updateLocation.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\DriverController::updateLocation
 * @see app/Http/Controllers/DriverController.php:131
 * @route '/api/driver/update-location'
 */
    const updateLocationForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: updateLocation.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\DriverController::updateLocation
 * @see app/Http/Controllers/DriverController.php:131
 * @route '/api/driver/update-location'
 */
        updateLocationForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: updateLocation.url(options),
            method: 'post',
        })
    
    updateLocation.form = updateLocationForm
/**
* @see \App\Http\Controllers\DriverController::acceptBooking
 * @see app/Http/Controllers/DriverController.php:195
 * @route '/api/driver/bookings/{bookingID}/accept'
 */
export const acceptBooking = (args: { bookingID: string | number } | [bookingID: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: acceptBooking.url(args, options),
    method: 'post',
})

acceptBooking.definition = {
    methods: ["post"],
    url: '/api/driver/bookings/{bookingID}/accept',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\DriverController::acceptBooking
 * @see app/Http/Controllers/DriverController.php:195
 * @route '/api/driver/bookings/{bookingID}/accept'
 */
acceptBooking.url = (args: { bookingID: string | number } | [bookingID: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return acceptBooking.definition.url
            .replace('{bookingID}', parsedArgs.bookingID.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverController::acceptBooking
 * @see app/Http/Controllers/DriverController.php:195
 * @route '/api/driver/bookings/{bookingID}/accept'
 */
acceptBooking.post = (args: { bookingID: string | number } | [bookingID: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: acceptBooking.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\DriverController::acceptBooking
 * @see app/Http/Controllers/DriverController.php:195
 * @route '/api/driver/bookings/{bookingID}/accept'
 */
    const acceptBookingForm = (args: { bookingID: string | number } | [bookingID: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: acceptBooking.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\DriverController::acceptBooking
 * @see app/Http/Controllers/DriverController.php:195
 * @route '/api/driver/bookings/{bookingID}/accept'
 */
        acceptBookingForm.post = (args: { bookingID: string | number } | [bookingID: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: acceptBooking.url(args, options),
            method: 'post',
        })
    
    acceptBooking.form = acceptBookingForm
/**
* @see \App\Http\Controllers\DriverController::declineBooking
 * @see app/Http/Controllers/DriverController.php:265
 * @route '/api/driver/bookings/{bookingID}/decline'
 */
export const declineBooking = (args: { bookingID: string | number } | [bookingID: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: declineBooking.url(args, options),
    method: 'post',
})

declineBooking.definition = {
    methods: ["post"],
    url: '/api/driver/bookings/{bookingID}/decline',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\DriverController::declineBooking
 * @see app/Http/Controllers/DriverController.php:265
 * @route '/api/driver/bookings/{bookingID}/decline'
 */
declineBooking.url = (args: { bookingID: string | number } | [bookingID: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return declineBooking.definition.url
            .replace('{bookingID}', parsedArgs.bookingID.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverController::declineBooking
 * @see app/Http/Controllers/DriverController.php:265
 * @route '/api/driver/bookings/{bookingID}/decline'
 */
declineBooking.post = (args: { bookingID: string | number } | [bookingID: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: declineBooking.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\DriverController::declineBooking
 * @see app/Http/Controllers/DriverController.php:265
 * @route '/api/driver/bookings/{bookingID}/decline'
 */
    const declineBookingForm = (args: { bookingID: string | number } | [bookingID: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: declineBooking.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\DriverController::declineBooking
 * @see app/Http/Controllers/DriverController.php:265
 * @route '/api/driver/bookings/{bookingID}/decline'
 */
        declineBookingForm.post = (args: { bookingID: string | number } | [bookingID: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: declineBooking.url(args, options),
            method: 'post',
        })
    
    declineBooking.form = declineBookingForm
/**
* @see \App\Http\Controllers\DriverController::arrived
 * @see app/Http/Controllers/DriverController.php:507
 * @route '/api/driver/arrived'
 */
export const arrived = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: arrived.url(options),
    method: 'post',
})

arrived.definition = {
    methods: ["post"],
    url: '/api/driver/arrived',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\DriverController::arrived
 * @see app/Http/Controllers/DriverController.php:507
 * @route '/api/driver/arrived'
 */
arrived.url = (options?: RouteQueryOptions) => {
    return arrived.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverController::arrived
 * @see app/Http/Controllers/DriverController.php:507
 * @route '/api/driver/arrived'
 */
arrived.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: arrived.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\DriverController::arrived
 * @see app/Http/Controllers/DriverController.php:507
 * @route '/api/driver/arrived'
 */
    const arrivedForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: arrived.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\DriverController::arrived
 * @see app/Http/Controllers/DriverController.php:507
 * @route '/api/driver/arrived'
 */
        arrivedForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: arrived.url(options),
            method: 'post',
        })
    
    arrived.form = arrivedForm
/**
* @see \App\Http\Controllers\DriverController::startTrip
 * @see app/Http/Controllers/DriverController.php:322
 * @route '/api/driver/bookings/start-trip'
 */
export const startTrip = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: startTrip.url(options),
    method: 'post',
})

startTrip.definition = {
    methods: ["post"],
    url: '/api/driver/bookings/start-trip',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\DriverController::startTrip
 * @see app/Http/Controllers/DriverController.php:322
 * @route '/api/driver/bookings/start-trip'
 */
startTrip.url = (options?: RouteQueryOptions) => {
    return startTrip.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverController::startTrip
 * @see app/Http/Controllers/DriverController.php:322
 * @route '/api/driver/bookings/start-trip'
 */
startTrip.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: startTrip.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\DriverController::startTrip
 * @see app/Http/Controllers/DriverController.php:322
 * @route '/api/driver/bookings/start-trip'
 */
    const startTripForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: startTrip.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\DriverController::startTrip
 * @see app/Http/Controllers/DriverController.php:322
 * @route '/api/driver/bookings/start-trip'
 */
        startTripForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: startTrip.url(options),
            method: 'post',
        })
    
    startTrip.form = startTripForm
/**
* @see \App\Http\Controllers\DriverController::arrivedDestination
 * @see app/Http/Controllers/DriverController.php:586
 * @route '/api/driver/bookings/arrived-destination'
 */
export const arrivedDestination = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: arrivedDestination.url(options),
    method: 'post',
})

arrivedDestination.definition = {
    methods: ["post"],
    url: '/api/driver/bookings/arrived-destination',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\DriverController::arrivedDestination
 * @see app/Http/Controllers/DriverController.php:586
 * @route '/api/driver/bookings/arrived-destination'
 */
arrivedDestination.url = (options?: RouteQueryOptions) => {
    return arrivedDestination.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverController::arrivedDestination
 * @see app/Http/Controllers/DriverController.php:586
 * @route '/api/driver/bookings/arrived-destination'
 */
arrivedDestination.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: arrivedDestination.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\DriverController::arrivedDestination
 * @see app/Http/Controllers/DriverController.php:586
 * @route '/api/driver/bookings/arrived-destination'
 */
    const arrivedDestinationForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: arrivedDestination.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\DriverController::arrivedDestination
 * @see app/Http/Controllers/DriverController.php:586
 * @route '/api/driver/bookings/arrived-destination'
 */
        arrivedDestinationForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: arrivedDestination.url(options),
            method: 'post',
        })
    
    arrivedDestination.form = arrivedDestinationForm
/**
* @see \App\Http\Controllers\DriverController::endTrip
 * @see app/Http/Controllers/DriverController.php:430
 * @route '/api/driver/bookings/end-trip'
 */
export const endTrip = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: endTrip.url(options),
    method: 'post',
})

endTrip.definition = {
    methods: ["post"],
    url: '/api/driver/bookings/end-trip',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\DriverController::endTrip
 * @see app/Http/Controllers/DriverController.php:430
 * @route '/api/driver/bookings/end-trip'
 */
endTrip.url = (options?: RouteQueryOptions) => {
    return endTrip.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverController::endTrip
 * @see app/Http/Controllers/DriverController.php:430
 * @route '/api/driver/bookings/end-trip'
 */
endTrip.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: endTrip.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\DriverController::endTrip
 * @see app/Http/Controllers/DriverController.php:430
 * @route '/api/driver/bookings/end-trip'
 */
    const endTripForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: endTrip.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\DriverController::endTrip
 * @see app/Http/Controllers/DriverController.php:430
 * @route '/api/driver/bookings/end-trip'
 */
        endTripForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: endTrip.url(options),
            method: 'post',
        })
    
    endTrip.form = endTripForm
/**
* @see \App\Http\Controllers\DriverController::cancelTrip
 * @see app/Http/Controllers/DriverController.php:366
 * @route '/api/driver/bookings/cancel-trip'
 */
export const cancelTrip = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: cancelTrip.url(options),
    method: 'post',
})

cancelTrip.definition = {
    methods: ["post"],
    url: '/api/driver/bookings/cancel-trip',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\DriverController::cancelTrip
 * @see app/Http/Controllers/DriverController.php:366
 * @route '/api/driver/bookings/cancel-trip'
 */
cancelTrip.url = (options?: RouteQueryOptions) => {
    return cancelTrip.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverController::cancelTrip
 * @see app/Http/Controllers/DriverController.php:366
 * @route '/api/driver/bookings/cancel-trip'
 */
cancelTrip.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: cancelTrip.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\DriverController::cancelTrip
 * @see app/Http/Controllers/DriverController.php:366
 * @route '/api/driver/bookings/cancel-trip'
 */
    const cancelTripForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: cancelTrip.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\DriverController::cancelTrip
 * @see app/Http/Controllers/DriverController.php:366
 * @route '/api/driver/bookings/cancel-trip'
 */
        cancelTripForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: cancelTrip.url(options),
            method: 'post',
        })
    
    cancelTrip.form = cancelTripForm
/**
* @see \App\Http\Controllers\DriverController::sendMessage
 * @see app/Http/Controllers/DriverController.php:560
 * @route '/api/driver/bookings/send-message'
 */
export const sendMessage = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sendMessage.url(options),
    method: 'post',
})

sendMessage.definition = {
    methods: ["post"],
    url: '/api/driver/bookings/send-message',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\DriverController::sendMessage
 * @see app/Http/Controllers/DriverController.php:560
 * @route '/api/driver/bookings/send-message'
 */
sendMessage.url = (options?: RouteQueryOptions) => {
    return sendMessage.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverController::sendMessage
 * @see app/Http/Controllers/DriverController.php:560
 * @route '/api/driver/bookings/send-message'
 */
sendMessage.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sendMessage.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\DriverController::sendMessage
 * @see app/Http/Controllers/DriverController.php:560
 * @route '/api/driver/bookings/send-message'
 */
    const sendMessageForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: sendMessage.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\DriverController::sendMessage
 * @see app/Http/Controllers/DriverController.php:560
 * @route '/api/driver/bookings/send-message'
 */
        sendMessageForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: sendMessage.url(options),
            method: 'post',
        })
    
    sendMessage.form = sendMessageForm
const driver = {
    verifyLogin: Object.assign(verifyLogin, verifyLogin),
createProfile: Object.assign(createProfile, createProfile),
appeal: Object.assign(appeal, appeal),
getProfileCard: Object.assign(getProfileCard, getProfileCard),
getUserInfo: Object.assign(getUserInfo, getUserInfo),
suspensionStatus: Object.assign(suspensionStatus, suspensionStatus),
getProfilePicture: Object.assign(getProfilePicture, getProfilePicture),
getDriverLicense: Object.assign(getDriverLicense, getDriverLicense),
getLicensePlate: Object.assign(getLicensePlate, getLicensePlate),
getVehiclePhoto: Object.assign(getVehiclePhoto, getVehiclePhoto),
getLtfrbFranchise: Object.assign(getLtfrbFranchise, getLtfrbFranchise),
getOrcr: Object.assign(getOrcr, getOrcr),
getBookingHistory: Object.assign(getBookingHistory, getBookingHistory),
goOnline: Object.assign(goOnline, goOnline),
goOffline: Object.assign(goOffline, goOffline),
updateLocation: Object.assign(updateLocation, updateLocation),
acceptBooking: Object.assign(acceptBooking, acceptBooking),
declineBooking: Object.assign(declineBooking, declineBooking),
arrived: Object.assign(arrived, arrived),
startTrip: Object.assign(startTrip, startTrip),
arrivedDestination: Object.assign(arrivedDestination, arrivedDestination),
endTrip: Object.assign(endTrip, endTrip),
cancelTrip: Object.assign(cancelTrip, cancelTrip),
sendMessage: Object.assign(sendMessage, sendMessage),
profilePicture: Object.assign(profilePicture, profilePicture),
}

export default driver