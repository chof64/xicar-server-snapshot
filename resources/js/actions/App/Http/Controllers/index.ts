import DriverAccountController from './DriverAccountController'
import DriverController from './DriverController'
import CustomerAccountController from './CustomerAccountController'
import CustomerController from './CustomerController'
import Account from './Account'
import MiddlewareTestController from './MiddlewareTestController'
import LoginController from './LoginController'
import BookingsController from './BookingsController'
import DriverRegistrationsController from './DriverRegistrationsController'

const Controllers = {
    DriverAccountController: Object.assign(DriverAccountController, DriverAccountController),
    DriverController: Object.assign(DriverController, DriverController),
    CustomerAccountController: Object.assign(CustomerAccountController, CustomerAccountController),
    CustomerController: Object.assign(CustomerController, CustomerController),
    Account: Object.assign(Account, Account),
    MiddlewareTestController: Object.assign(MiddlewareTestController, MiddlewareTestController),
    LoginController: Object.assign(LoginController, LoginController),
    BookingsController: Object.assign(BookingsController, BookingsController),
    DriverRegistrationsController: Object.assign(DriverRegistrationsController, DriverRegistrationsController),
}

export default Controllers