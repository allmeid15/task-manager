import {post} from "@/composable/useApi.js";
import { useUserStore } from "@/stores/userSession.js";
import router from "@/router/index.js";
import axios from "axios";

export async function login(form){
    try {

        const res = await post('api/login', form);

        if (res && res.status === 200) {
            useUserStore().setUser({
                id: res.data.user.id,
                name: res.data.user.name,
                email: res.data.user.email,
            });
            useUserStore().setToken(res.data.access_token);
            useUserStore().setIsLoggedIn();
            router.push('/users');
            return res.data.user;
        }
        return null;
    } catch (e) {
        console.error("Login error: ", e);
        return null;
    }
}

export async function logout() {
    try {
        return await post('api/logout').then(
            res => {
                if(res) {
                    if (res.status === 200) {
                        useUserStore().logoutUser()
                        router.push('/login')
                        return res;
                    }
                }
                return null
            }
        );
    } catch (e) {
        return null;
    }
}