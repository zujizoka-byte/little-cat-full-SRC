import axios from 'axios';
import { useAlert } from '@/composables/useAlert';
import { router } from '@inertiajs/vue3';
import { route } from 'ziggy-js';

/**
 * Axios request wrapper service với error handling chung
 *
 * @example
 * import { request } from '@/utils/request';
 * import { route } from 'ziggy-js';
 *
 * // GET request
 * const response = await request.get(route('users.index'));
 *
 * // POST request với auto error handling
 * await request.post(route('users.store'), { name: 'John' });
 *
 * // POST request với axios config và error options
 * await request.post(
 *   route('users.store'),
 *   { name: 'John' },
 *   { headers: { 'Custom-Header': 'value' } }, // axios config
 *   { showError: false } // error handling options
 * );
 *
 * // POST request không hiển thị error tự động
 * await request.post(route('users.store'), { name: 'John' }, {}, { showError: false });
 */

// Tạo axios instance
const axiosInstance = axios.create({
  headers: {
    'X-Requested-With': 'XMLHttpRequest',
    Accept: 'application/json',
  },
});

// Request interceptor - Thêm CSRF token vào mọi request
axiosInstance.interceptors.request.use(
  config => {
    const token = document.head.querySelector('meta[name="csrf-token"]');
    if (token) {
      config.headers['X-CSRF-TOKEN'] = token.content;
    }
    return config;
  },
  error => {
    return Promise.reject(error);
  }
);

/**
 * Xử lý lỗi từ server response
 * @param {Error} error - Axios error object
 * @param {Object} options - Options cho error handling
 * @returns {Promise<never>} - Rejected promise với error info
 */
const handleError = (error, options = {}) => {
  const { showError = true, showValidationErrors = true } = options;

  // Nếu không phải response error (network error, etc.)
  if (!error.response) {
    const message =
      error.message ||
      'Không thể kết nối đến server. Vui lòng kiểm tra kết nối mạng.';

    if (showError) {
      const { error: showErrorAlert } = useAlert();
      showErrorAlert('Lỗi kết nối', message, true);
    }

    return Promise.reject({
      message,
      isNetworkError: true,
      originalError: error,
    });
  }

  const { response } = error;
  const { status, data } = response;

  // Handle các HTTP status codes phổ biến
  switch (status) {
    case 401: // Unauthorized
      if (showError) {
        const { error: showErrorAlert } = useAlert();
        showErrorAlert(
          'Phiên đăng nhập hết hạn',
          'Vui lòng đăng nhập lại để tiếp tục.',
          true
        );
      }
      // Redirect to login page
      router.visit(route('login'));
      break;

    case 403: // Forbidden
      if (showError) {
        const { error: showErrorAlert } = useAlert();
        showErrorAlert(
          'Không có quyền truy cập',
          'Bạn không có quyền thực hiện hành động này.',
          true
        );
      }
      break;

    case 404: // Not Found
      if (showError) {
        const { error: showErrorAlert } = useAlert();
        showErrorAlert(
          'Không tìm thấy',
          data?.message || 'Tài nguyên bạn tìm kiếm không tồn tại.',
          true
        );
      }
      break;

    case 422: // Validation Error
      if (showError && showValidationErrors) {
        const { error: showErrorAlert } = useAlert();
        let errorMessage = 'Vui lòng kiểm tra lại thông tin đã nhập.';

        // Extract validation errors
        if (data?.errors) {
          const firstError = Object.values(data.errors)[0];
          if (Array.isArray(firstError) && firstError.length > 0) {
            errorMessage = firstError[0];
          } else if (typeof firstError === 'string') {
            errorMessage = firstError;
          }
        } else if (data?.message) {
          errorMessage = data.message;
        }

        showErrorAlert('Lỗi xác thực', errorMessage, true);
      }
      break;

    case 429: // Too Many Requests
      if (showError) {
        const { error: showErrorAlert } = useAlert();
        showErrorAlert(
          'Quá nhiều yêu cầu',
          'Vui lòng đợi một lát trước khi thử lại.',
          true
        );
      }
      break;

    case 500: // Internal Server Error
    case 503: // Service Unavailable
      if (showError) {
        const { error: showErrorAlert } = useAlert();
        showErrorAlert(
          'Lỗi server',
          data?.message ||
            'Đã xảy ra lỗi không mong muốn. Vui lòng thử lại sau.',
          true
        );
      }
      break;

    default:
      if (showError) {
        const { error: showErrorAlert } = useAlert();
        showErrorAlert(
          'Đã xảy ra lỗi',
          data?.message || `Lỗi ${status}: ${error.message}`,
          true
        );
      }
  }

  // Return rejected promise với error info
  return Promise.reject({
    status,
    message: data?.message || error.message,
    errors: data?.errors || {},
    data: data || {},
    response,
    originalError: error,
  });
};

/**
 * Request wrapper class
 */
class RequestService {
  /**
   * GET request
   * @param {string} url - Request URL
   * @param {Object} config - Axios config (params, headers, etc.)
   * @param {Object} options - Error handling options
   * @returns {Promise} - Axios response
   */
  async get(url, config = {}, options = {}) {
    try {
      const response = await axiosInstance.get(url, config);
      return response;
    } catch (error) {
      return handleError(error, options);
    }
  }

  /**
   * POST request
   * @param {string} url - Request URL
   * @param {any} data - Request data
   * @param {Object} config - Axios config (headers, etc.)
   * @param {Object} options - Error handling options
   * @returns {Promise} - Axios response
   */
  async post(url, data = {}, config = {}, options = {}) {
    try {
      const response = await axiosInstance.post(url, data, config);
      return response;
    } catch (error) {
      return handleError(error, options);
    }
  }

  /**
   * PUT request
   * @param {string} url - Request URL
   * @param {any} data - Request data
   * @param {Object} config - Axios config (headers, etc.)
   * @param {Object} options - Error handling options
   * @returns {Promise} - Axios response
   */
  async put(url, data = {}, config = {}, options = {}) {
    try {
      const response = await axiosInstance.put(url, data, config);
      return response;
    } catch (error) {
      return handleError(error, options);
    }
  }

  /**
   * PATCH request
   * @param {string} url - Request URL
   * @param {any} data - Request data
   * @param {Object} config - Axios config (headers, etc.)
   * @param {Object} options - Error handling options
   * @returns {Promise} - Axios response
   */
  async patch(url, data = {}, config = {}, options = {}) {
    try {
      const response = await axiosInstance.patch(url, data, config);
      return response;
    } catch (error) {
      return handleError(error, options);
    }
  }

  /**
   * DELETE request
   * @param {string} url - Request URL
   * @param {Object} config - Axios config (headers, etc.)
   * @param {Object} options - Error handling options
   * @returns {Promise} - Axios response
   */
  async delete(url, config = {}, options = {}) {
    try {
      const response = await axiosInstance.delete(url, config);
      return response;
    } catch (error) {
      return handleError(error, options);
    }
  }

  /**
   * Upload file với progress tracking
   * @param {string} url - Request URL
   * @param {FormData} formData - FormData chứa file
   * @param {Function} onProgress - Progress callback
   * @param {Object} options - Error handling options
   * @returns {Promise} - Axios response
   */
  async upload(url, formData, onProgress = null, options = {}) {
    try {
      const config = {};

      if (onProgress) {
        config.onUploadProgress = progressEvent => {
          if (progressEvent.total) {
            const percentCompleted = Math.round(
              (progressEvent.loaded * 100) / progressEvent.total
            );
            onProgress(percentCompleted, progressEvent);
          }
        };
      }

      const response = await axiosInstance.post(url, formData, {
        ...config,
        headers: {
          'Content-Type': 'multipart/form-data',
        },
      });

      return response;
    } catch (error) {
      return handleError(error, options);
    }
  }

  /**
   * Tạo custom request với method tùy chỉnh
   * @param {Object} config - Axios config
   * @param {Object} options - Error handling options
   * @returns {Promise} - Axios response
   */
  async request(config, options = {}) {
    try {
      const response = await axiosInstance.request(config);
      return response;
    } catch (error) {
      return handleError(error, options);
    }
  }
}

// Export singleton instance
export const request = new RequestService();

// Export default
export default request;
