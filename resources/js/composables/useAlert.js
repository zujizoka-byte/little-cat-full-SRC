import Swal from 'sweetalert2';

export function useAlert() {
  /**
   * Show a confirmation dialog
   * @param {string} title - The title of the dialog
   * @param {string} text - The text content of the dialog
   * @param {string} confirmButtonText - Text for confirm button (default: 'Xác nhận')
   * @param {string} cancelButtonText - Text for cancel button (default: 'Hủy')
   * @param {string} icon - Icon type ('success', 'error', 'warning', 'info', 'question') (default: 'question')
   * @returns {Promise<boolean>} - Returns true if confirmed, false if cancelled
   */
  const confirm = async (
    title,
    text = '',
    confirmButtonText = 'Xác nhận',
    cancelButtonText = 'Hủy',
    icon = 'question'
  ) => {
    const result = await Swal.fire({
      title: title,
      text: text,
      icon: icon,
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#9ca3af',
      confirmButtonText: confirmButtonText,
      cancelButtonText: cancelButtonText,
      reverseButtons: true,
      allowOutsideClick: false,
      allowEscapeKey: false,
    });

    return result.isConfirmed;
  };

  /**
   * Show a success notice
   * @param {string} title - The title of the notice
   * @param {string} text - The text content of the notice
   * @param {number} timer - Auto close timer in milliseconds (default: 3000)
   */
  const notice = (text = '', timer = 2000) => {
    Swal.fire({
      text: text,
      icon: 'success',
      timer: timer,
      showConfirmButton: false,
      timerProgressBar: true,
      position: 'top-end',
      toast: true,
    });
  };

  /**
   * Toast notice for errors (same layout as notice()).
   * @param {string} text
   * @param {number} timer - ms (default 6000 for longer validation copy)
   */
  const noticeError = (text = '', timer = 6000) => {
    Swal.fire({
      text: text,
      icon: 'error',
      timer: timer,
      showConfirmButton: false,
      timerProgressBar: true,
      position: 'top-end',
      toast: true,
    });
  };

  /**
   * Show an alert dialog
   * @param {string} title - The title of the alert
   * @param {string} text - The text content of the alert
   * @param {string} icon - The icon type ('success', 'error', 'warning', 'info', 'question')
   * @param {string} confirmButtonText - Text for confirm button (default: 'OK')
   * @param {boolean} asToast - Show as toast notification (default: false)
   */
  const alert = (
    title,
    text = '',
    icon = 'info',
    confirmButtonText = 'OK',
    asToast = false
  ) => {
    const config = {
      title: title,
      text: text,
      icon: icon,
      confirmButtonText: confirmButtonText,
      confirmButtonColor: '#3085d6',
    };

    if (asToast) {
      config.position = 'top-end';
      config.toast = true;
      config.showConfirmButton = false;
      config.timer = 5000;
      config.timerProgressBar = true;
    }

    Swal.fire(config);
  };

  /**
   * Show an error alert
   * @param {string} title - The title of the error
   * @param {string} text - The text content of the error
   * @param {boolean} asToast - Show as toast notification (default: false)
   */
  const error = (title, text = '', asToast = false) => {
    alert(title, text, 'error', 'Đóng', asToast);
  };

  /**
   * Show a warning alert
   * @param {string} title - The title of the warning
   * @param {string} text - The text content of the warning
   */
  const warning = (title, text = '') => {
    alert(title, text, 'warning', 'Đóng');
  };

  /**
   * Show an info alert
   * @param {string} title - The title of the info
   * @param {string} text - The text content of the info
   */
  const info = (title, text = '') => {
    alert(title, text, 'info', 'Đóng');
  };

  return {
    confirm,
    notice,
    noticeError,
    alert,
    error,
    warning,
    info,
  };
}
