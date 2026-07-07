import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\DriverAccountController::verifyLogin
 * @see app/Http/Controllers/DriverAccountController.php:196
 * @route '/api/driver/verify-login'
 */
export const verifyLogin = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: verifyLogin.url(options),
    method: 'get',
})

verifyLogin.definition = {
    methods: ["get","head"],
    url: '/api/driver/verify-login',
} satisfies RouteDefinition<["get","head"]>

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
verifyLogin.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: verifyLogin.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\DriverAccountController::verifyLogin
 * @see app/Http/Controllers/DriverAccountController.php:196
 * @route '/api/driver/verify-login'
 */
verifyLogin.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: verifyLogin.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\DriverAccountController::verifyLogin
 * @see app/Http/Controllers/DriverAccountController.php:196
 * @route '/api/driver/verify-login'
 */
    const verifyLoginForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: verifyLogin.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\DriverAccountController::verifyLogin
 * @see app/Http/Controllers/DriverAccountController.php:196
 * @route '/api/driver/verify-login'
 */
        verifyLoginForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: verifyLogin.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\DriverAccountController::verifyLogin
 * @see app/Http/Controllers/DriverAccountController.php:196
 * @route '/api/driver/verify-login'
 */
        verifyLoginForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: verifyLogin.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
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
* @see \App\Http\Controllers\DriverAccountController::submitAppeal
 * @see app/Http/Controllers/DriverAccountController.php:502
 * @route '/api/driver/appeal'
 */
export const submitAppeal = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: submitAppeal.url(options),
    method: 'post',
})

submitAppeal.definition = {
    methods: ["post"],
    url: '/api/driver/appeal',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\DriverAccountController::submitAppeal
 * @see app/Http/Controllers/DriverAccountController.php:502
 * @route '/api/driver/appeal'
 */
submitAppeal.url = (options?: RouteQueryOptions) => {
    return submitAppeal.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverAccountController::submitAppeal
 * @see app/Http/Controllers/DriverAccountController.php:502
 * @route '/api/driver/appeal'
 */
submitAppeal.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: submitAppeal.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\DriverAccountController::submitAppeal
 * @see app/Http/Controllers/DriverAccountController.php:502
 * @route '/api/driver/appeal'
 */
    const submitAppealForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: submitAppeal.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\DriverAccountController::submitAppeal
 * @see app/Http/Controllers/DriverAccountController.php:502
 * @route '/api/driver/appeal'
 */
        submitAppealForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: submitAppeal.url(options),
            method: 'post',
        })
    
    submitAppeal.form = submitAppealForm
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
* @see \App\Http\Controllers\DriverAccountController::getSuspensionStatus
 * @see app/Http/Controllers/DriverAccountController.php:234
 * @route '/api/driver/suspension-status'
 */
export const getSuspensionStatus = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getSuspensionStatus.url(options),
    method: 'get',
})

getSuspensionStatus.definition = {
    methods: ["get","head"],
    url: '/api/driver/suspension-status',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\DriverAccountController::getSuspensionStatus
 * @see app/Http/Controllers/DriverAccountController.php:234
 * @route '/api/driver/suspension-status'
 */
getSuspensionStatus.url = (options?: RouteQueryOptions) => {
    return getSuspensionStatus.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverAccountController::getSuspensionStatus
 * @see app/Http/Controllers/DriverAccountController.php:234
 * @route '/api/driver/suspension-status'
 */
getSuspensionStatus.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getSuspensionStatus.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\DriverAccountController::getSuspensionStatus
 * @see app/Http/Controllers/DriverAccountController.php:234
 * @route '/api/driver/suspension-status'
 */
getSuspensionStatus.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: getSuspensionStatus.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\DriverAccountController::getSuspensionStatus
 * @see app/Http/Controllers/DriverAccountController.php:234
 * @route '/api/driver/suspension-status'
 */
    const getSuspensionStatusForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: getSuspensionStatus.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\DriverAccountController::getSuspensionStatus
 * @see app/Http/Controllers/DriverAccountController.php:234
 * @route '/api/driver/suspension-status'
 */
        getSuspensionStatusForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: getSuspensionStatus.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\DriverAccountController::getSuspensionStatus
 * @see app/Http/Controllers/DriverAccountController.php:234
 * @route '/api/driver/suspension-status'
 */
        getSuspensionStatusForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: getSuspensionStatus.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    getSuspensionStatus.form = getSuspensionStatusForm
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
* @see \App\Http\Controllers\DriverAccountController::getorcr
 * @see app/Http/Controllers/DriverAccountController.php:467
 * @route '/api/driver/get-orcr'
 */
export const getorcr = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getorcr.url(options),
    method: 'get',
})

getorcr.definition = {
    methods: ["get","head"],
    url: '/api/driver/get-orcr',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\DriverAccountController::getorcr
 * @see app/Http/Controllers/DriverAccountController.php:467
 * @route '/api/driver/get-orcr'
 */
getorcr.url = (options?: RouteQueryOptions) => {
    return getorcr.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverAccountController::getorcr
 * @see app/Http/Controllers/DriverAccountController.php:467
 * @route '/api/driver/get-orcr'
 */
getorcr.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getorcr.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\DriverAccountController::getorcr
 * @see app/Http/Controllers/DriverAccountController.php:467
 * @route '/api/driver/get-orcr'
 */
getorcr.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: getorcr.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\DriverAccountController::getorcr
 * @see app/Http/Controllers/DriverAccountController.php:467
 * @route '/api/driver/get-orcr'
 */
    const getorcrForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: getorcr.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\DriverAccountController::getorcr
 * @see app/Http/Controllers/DriverAccountController.php:467
 * @route '/api/driver/get-orcr'
 */
        getorcrForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: getorcr.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\DriverAccountController::getorcr
 * @see app/Http/Controllers/DriverAccountController.php:467
 * @route '/api/driver/get-orcr'
 */
        getorcrForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: getorcr.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    getorcr.form = getorcrForm
/**
* @see \App\Http\Controllers\DriverAccountController::getPublicProfilePicture
 * @see app/Http/Controllers/DriverAccountController.php:303
 * @route '/api/driver/{driverID}/get-public-profile-picture'
 */
export const getPublicProfilePicture = (args: { driverID: string | number } | [driverID: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getPublicProfilePicture.url(args, options),
    method: 'get',
})

getPublicProfilePicture.definition = {
    methods: ["get","head"],
    url: '/api/driver/{driverID}/get-public-profile-picture',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\DriverAccountController::getPublicProfilePicture
 * @see app/Http/Controllers/DriverAccountController.php:303
 * @route '/api/driver/{driverID}/get-public-profile-picture'
 */
getPublicProfilePicture.url = (args: { driverID: string | number } | [driverID: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return getPublicProfilePicture.definition.url
            .replace('{driverID}', parsedArgs.driverID.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverAccountController::getPublicProfilePicture
 * @see app/Http/Controllers/DriverAccountController.php:303
 * @route '/api/driver/{driverID}/get-public-profile-picture'
 */
getPublicProfilePicture.get = (args: { driverID: string | number } | [driverID: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getPublicProfilePicture.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\DriverAccountController::getPublicProfilePicture
 * @see app/Http/Controllers/DriverAccountController.php:303
 * @route '/api/driver/{driverID}/get-public-profile-picture'
 */
getPublicProfilePicture.head = (args: { driverID: string | number } | [driverID: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: getPublicProfilePicture.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\DriverAccountController::getPublicProfilePicture
 * @see app/Http/Controllers/DriverAccountController.php:303
 * @route '/api/driver/{driverID}/get-public-profile-picture'
 */
    const getPublicProfilePictureForm = (args: { driverID: string | number } | [driverID: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: getPublicProfilePicture.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\DriverAccountController::getPublicProfilePicture
 * @see app/Http/Controllers/DriverAccountController.php:303
 * @route '/api/driver/{driverID}/get-public-profile-picture'
 */
        getPublicProfilePictureForm.get = (args: { driverID: string | number } | [driverID: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: getPublicProfilePicture.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\DriverAccountController::getPublicProfilePicture
 * @see app/Http/Controllers/DriverAccountController.php:303
 * @route '/api/driver/{driverID}/get-public-profile-picture'
 */
        getPublicProfilePictureForm.head = (args: { driverID: string | number } | [driverID: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: getPublicProfilePicture.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    getPublicProfilePicture.form = getPublicProfilePictureForm
/**
* @see \App\Http\Controllers\DriverAccountController::createDriverAccount
 * @see app/Http/Controllers/DriverAccountController.php:143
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
* @see \App\Http\Controllers\DriverAccountController::createDriverAccount
 * @see app/Http/Controllers/DriverAccountController.php:143
 * @route '/api/create-driver-account'
 */
createDriverAccount.url = (options?: RouteQueryOptions) => {
    return createDriverAccount.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\DriverAccountController::createDriverAccount
 * @see app/Http/Controllers/DriverAccountController.php:143
 * @route '/api/create-driver-account'
 */
createDriverAccount.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: createDriverAccount.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\DriverAccountController::createDriverAccount
 * @see app/Http/Controllers/DriverAccountController.php:143
 * @route '/api/create-driver-account'
 */
    const createDriverAccountForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: createDriverAccount.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\DriverAccountController::createDriverAccount
 * @see app/Http/Controllers/DriverAccountController.php:143
 * @route '/api/create-driver-account'
 */
        createDriverAccountForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: createDriverAccount.url(options),
            method: 'post',
        })
    
    createDriverAccount.form = createDriverAccountForm
const DriverAccountController = { verifyLogin, createProfile, submitAppeal, getProfileCard, getUserInfo, getSuspensionStatus, getProfilePicture, getDriverLicense, getLicensePlate, getVehiclePhoto, getLtfrbFranchise, getorcr, getPublicProfilePicture, createDriverAccount }

export default DriverAccountController