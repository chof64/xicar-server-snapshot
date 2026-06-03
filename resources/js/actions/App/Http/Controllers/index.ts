import LoginController from './LoginController'
import DriverController from './DriverController'
import DriverAccountController from './DriverAccountController'
import CustomerController from './CustomerController'
import CustomerAccountController from './CustomerAccountController'
import MiddlewareTestController from './MiddlewareTestController'
const Controllers = {
    LoginController: Object.assign(LoginController, LoginController),
DriverController: Object.assign(DriverController, DriverController),
DriverAccountController: Object.assign(DriverAccountController, DriverAccountController),
CustomerController: Object.assign(CustomerController, CustomerController),
CustomerAccountController: Object.assign(CustomerAccountController, CustomerAccountController),
MiddlewareTestController: Object.assign(MiddlewareTestController, MiddlewareTestController),
}

export default Controllers