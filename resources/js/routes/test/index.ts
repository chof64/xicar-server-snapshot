import auth from './auth'
import driver from './driver'
import admin from './admin'
import customer from './customer'
const test = {
    auth: Object.assign(auth, auth),
driver: Object.assign(driver, driver),
admin: Object.assign(admin, admin),
customer: Object.assign(customer, customer),
}

export default test