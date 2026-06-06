import LoginController from './LoginController'
import DriverAccountController from './DriverAccountController'
import DriverController from './DriverController'
import CustomerAccountController from './CustomerAccountController'
import CustomerController from './CustomerController'
import MiddlewareTestController from './MiddlewareTestController'
const Controllers = {
    LoginController: Object.assign(LoginController, LoginController),
DriverAccountController: Object.assign(DriverAccountController, DriverAccountController),
DriverController: Object.assign(DriverController, DriverController),
CustomerAccountController: Object.assign(CustomerAccountController, CustomerAccountController),
CustomerController: Object.assign(CustomerController, CustomerController),
MiddlewareTestController: Object.assign(MiddlewareTestController, MiddlewareTestController),
}

export default Controllers