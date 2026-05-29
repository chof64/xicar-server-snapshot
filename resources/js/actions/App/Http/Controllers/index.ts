import LoginController from './LoginController'
import DriverController from './DriverController'
import CustomerController from './CustomerController'
import AccountController from './AccountController'
import MiddlewareTestController from './MiddlewareTestController'
const Controllers = {
    LoginController: Object.assign(LoginController, LoginController),
DriverController: Object.assign(DriverController, DriverController),
CustomerController: Object.assign(CustomerController, CustomerController),
AccountController: Object.assign(AccountController, AccountController),
MiddlewareTestController: Object.assign(MiddlewareTestController, MiddlewareTestController),
}

export default Controllers