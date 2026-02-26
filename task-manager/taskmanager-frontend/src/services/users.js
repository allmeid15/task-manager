import {get, post} from "@/composable/useApi.js";


export async function getUsers(form){
    try {

        const res = await get('api/users');
        console.log('Login Response ', res.status, res.data);

        if (res && res.status === 200) {
            return res.data;
        }
        return null;
    } catch (e) {
        console.error("Login error: ", e);
        return null;
    }
}

export async function storeUser(form) {
    try {
        const res = await post("api/users", form);
        if (res && res.status === 201) {
            return res.data;
        }
        console.warn("No user created");
        return null;
    } catch (e) {
        console.error("Error storing user:", e.message, { url: "api/users", error: e});
        return null;
    }
}
