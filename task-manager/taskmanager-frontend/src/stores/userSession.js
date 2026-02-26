import { defineStore } from 'pinia';

export const useUserStore = defineStore('userSession', {
    state: () => ({
        user: localStorage.getItem('user') || null,
        token: localStorage.getItem('token') || null,
        isLoggedIn:false,

    }),


    actions: {

        setUser(userData) {
        console.debug('[userSession.js] setUser called with:', userData);
        this.user = {
            id: userData.id ||null,
            name: userData.name ||null,
            email: userData.email ||null,
        };
        localStorage.setItem('user', JSON.stringify(this.user))
        console.debug('[userSession.js] User state updated:', this.user);
    },

    setToken(token) {
        console.debug('[userSession.js] setToken called with:', token);
        this.token = token;
        localStorage.setItem('token', token);
    },

    setIsLoggedIn(){
        console.debug('[userSession.js] setIsLoggedIn triggered');
        this.isLoggedIn = true;
    },
    logoutUser() {
        console.debug('[userSession,js] logout triggered');
        this.user = null;
        this.token = null;
        this.isLoggedIn = false;
        localStorage.removeItem('token');
        console.debug('[userSession.js] User and token cleared');
    },
    },
})