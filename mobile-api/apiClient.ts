/**
 * Axios API Client for Mobile App (Z-app)
 * Copy or import this into your mobile React Native / Expo app!
 */
import axios from 'axios';

// NOTE FOR PHYSICAL DEVICES & EMULATORS:
// - Android Emulator: use 'http://10.0.2.2:8000/api'
// - iOS Simulator: use 'http://localhost:8000/api'
// - Physical Phone (Expo Go / APK): use your PC LAN IP, e.g. 'http://192.168.1.XX:8000/api'
export const API_BASE_URL = 'http://10.0.2.2:8000/api';

export const apiClient = axios.create({
  baseURL: API_BASE_URL,
  headers: {
    'Content-Type': 'application/json',
    'Accept': 'application/json',
  },
  timeout: 10000,
});

export const SubscriptionApi = {
  // Check backend connectivity
  testConnection: async () => {
    const res = await apiClient.get('/test-connection');
    return res.data;
  },

  // Get all subscriptions
  getSubscriptions: async (userId?: string) => {
    const res = await apiClient.get('/subscriptions', {
      params: userId ? { userId } : {},
    });
    return res.data;
  },

  // Create new subscription
  createSubscription: async (data: any) => {
    const res = await apiClient.post('/subscriptions', data);
    return res.data;
  },

  // Update subscription
  updateSubscription: async (id: number | string, data: any) => {
    const res = await apiClient.patch(`/subscriptions/${id}`, data);
    return res.data;
  },

  // Toggle active/inactive status
  toggleActive: async (id: number | string) => {
    const res = await apiClient.post(`/subscriptions/${id}/toggle`);
    return res.data;
  },

  // Delete subscription
  deleteSubscription: async (id: number | string) => {
    const res = await apiClient.delete(`/subscriptions/${id}`);
    return res.data;
  },

  // Aggregated analytics
  getStats: async () => {
    const res = await apiClient.get('/subscriptions-stats');
    return res.data;
  },
};

export default apiClient;
