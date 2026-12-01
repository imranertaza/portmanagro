import axios from "axios";
import { defineStore } from "pinia";

/**
 * Pinia store for managing admin authentication state.
 *
 * Stores the authentication token, current user role, and permissions.
 * Provides helper to check permission access.
 */
export const useAuthStore = defineStore('auth', {
  state: () => ({
    isHttponly: import.meta.env.VITE_IS_HTTPONLY === 'true', // Config flag
    token: localStorage.getItem("token") || null,           // Sanctum API token
    role: localStorage.getItem("role") || null,            // Current user role (e.g., 'admin', 'editor')
    permissions: [],       // Array of permission strings
    modules: [],           // Array of enabled module keys
  }),
  actions: {
    /**
     * Fetch current user's role and permissions from backend.
     */
    async fetchRoleAndPermissions() {
      const res = await axios.get('/api/admin/me');
      this.role = res.data.role;
      this.permissions = res.data.permissions || [];
      this.modules = res.data.modules || [];
    },
    /**
     * Clear all auth state and local storage when unauthenticated or on logout.
     */
    resetAuth() {
      this.token = null;
      this.role = null;
      this.permissions = [];
      this.modules = [];

      localStorage.removeItem('token');
      localStorage.removeItem('isAuthenticated');
      localStorage.removeItem('role');

      delete axios.defaults.headers.common['Authorization'];
    },
    /**
     * Check if current user has a specific permission.
     *
     * @param {string} permission - Permission name to check
     * @returns {boolean} True if user has the permission
     */
    hasPermission(permission) {
      if (this.role === 'super-admin') {
        return true;
      }
      return this.permissions.includes(permission);
    },
    /**
     * Check if a specific module is enabled.
     *
     * @param {string} moduleKey - Module key to check
     * @returns {boolean} True if module is enabled
     */
    isModuleEnabled(moduleKey) {
      return this.modules.includes(moduleKey);
    }
  }
});
