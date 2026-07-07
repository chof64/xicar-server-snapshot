import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../wayfinder'
/**
* @see \AuthController::requestOTP
 * @see [unknown]:0
 * @route '/api/otp/send'
 */
export const requestOTP = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: requestOTP.url(options),
    method: 'post',
})

requestOTP.definition = {
    methods: ["post"],
    url: '/api/otp/send',
} satisfies RouteDefinition<["post"]>

/**
* @see \AuthController::requestOTP
 * @see [unknown]:0
 * @route '/api/otp/send'
 */
requestOTP.url = (options?: RouteQueryOptions) => {
    return requestOTP.definition.url + queryParams(options)
}

/**
* @see \AuthController::requestOTP
 * @see [unknown]:0
 * @route '/api/otp/send'
 */
requestOTP.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: requestOTP.url(options),
    method: 'post',
})

    /**
* @see \AuthController::requestOTP
 * @see [unknown]:0
 * @route '/api/otp/send'
 */
    const requestOTPForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: requestOTP.url(options),
        method: 'post',
    })

            /**
* @see \AuthController::requestOTP
 * @see [unknown]:0
 * @route '/api/otp/send'
 */
        requestOTPForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: requestOTP.url(options),
            method: 'post',
        })
    
    requestOTP.form = requestOTPForm
/**
* @see \AuthController::verifyOTP
 * @see [unknown]:0
 * @route '/api/otp/verify'
 */
export const verifyOTP = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: verifyOTP.url(options),
    method: 'post',
})

verifyOTP.definition = {
    methods: ["post"],
    url: '/api/otp/verify',
} satisfies RouteDefinition<["post"]>

/**
* @see \AuthController::verifyOTP
 * @see [unknown]:0
 * @route '/api/otp/verify'
 */
verifyOTP.url = (options?: RouteQueryOptions) => {
    return verifyOTP.definition.url + queryParams(options)
}

/**
* @see \AuthController::verifyOTP
 * @see [unknown]:0
 * @route '/api/otp/verify'
 */
verifyOTP.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: verifyOTP.url(options),
    method: 'post',
})

    /**
* @see \AuthController::verifyOTP
 * @see [unknown]:0
 * @route '/api/otp/verify'
 */
    const verifyOTPForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: verifyOTP.url(options),
        method: 'post',
    })

            /**
* @see \AuthController::verifyOTP
 * @see [unknown]:0
 * @route '/api/otp/verify'
 */
        verifyOTPForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: verifyOTP.url(options),
            method: 'post',
        })
    
    verifyOTP.form = verifyOTPForm
const AuthController = { requestOTP, verifyOTP }

export default AuthController