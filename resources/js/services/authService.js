import { signInWithEmailAndPassword, signOut } from 'firebase/auth';
import { auth } from './firebase';

export async function login(credentials, { onSuccess, onError }) {
    try {
        const userCred = await signInWithEmailAndPassword(
            auth,
            credentials.email,
            credentials.password,
        );
        const token = await userCred.user.getIdToken();
        const result = {
            user: userCred.user,
            token,
        };
        document.cookie = `firebase_token=${token}; Path=/; SameSite=Lax`;

        if (onSuccess) {
            onSuccess(result);
        }
    } catch (error) {
        if (onError) {
            onError(error);
        }

        throw error;
    }
}

export async function logout() {
    document.cookie =
        'firebase_token=; path=/; expires=Thu, 01 Jan 1970 00:00:00 UTC;';

    return signOut(auth);
}
