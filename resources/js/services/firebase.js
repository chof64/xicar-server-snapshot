// Import the functions you need from the SDKs you need
import { getAnalytics } from 'firebase/analytics';
import { initializeApp } from 'firebase/app';
import { getAuth } from 'firebase/auth';
// TODO: Add SDKs for Firebase products that you want to use
// https://firebase.google.com/docs/web/setup#available-libraries

// Your web app's Firebase configuration
// For Firebase JS SDK v7.20.0 and later, measurementId is optional
const firebaseConfig = {
    apiKey: 'AIzaSyDCJhu8LdIcxsntAd-cmZRPyqnS_esAviU',
    authDomain: 'xicarv2.firebaseapp.com',
    databaseURL: 'https://xicarv2-default-rtdb.firebaseio.com',
    projectId: 'xicarv2',
    storageBucket: 'xicarv2.firebasestorage.app',
    messagingSenderId: '801407203269',
    appId: '1:801407203269:web:a173e5ca29c6d8190a7dac',
    measurementId: 'G-YXLG17GGE8',
};

// Initialize Firebase
const app = initializeApp(firebaseConfig);
const analytics = getAnalytics(app);
export const auth = getAuth(app);
