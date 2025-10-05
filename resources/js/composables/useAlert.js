import Swal from 'sweetalert2';

export function useAlert() {
  /**
   * Show a confirmation dialog
   * @param {string} title - The title of the dialog
   * @param {string} text - The text content of the dialog
   * @param {string} confirmButtonText - Text for confirm button (default: 'Xác nhận')
   * @param {string} cancelButtonText - Text for cancel button (default: 'Hủy')
   * @returns {Promise<boolean>} - Returns true if confirmed, false if cancelled
   */
  const confirm = async (
    title,
    text = '',
    confirmButtonText = 'Xác nhận',
    cancelButtonText = 'Hủy'
  ) => {
    const result = await Swal.fire({
      title: title,
      text: text,
      icon: 'question',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: confirmButtonText,
      cancelButtonText: cancelButtonText,
      reverseButtons: true,
    });

    return result.isConfirmed;
  };

  /**
   * Show a success notice
   * @param {string} title - The title of the notice
   * @param {string} text - The text content of the notice
   * @param {number} timer - Auto close timer in milliseconds (default: 3000)
   */
  const notice = (title, text = '', timer = 3000) => {
    Swal.fire({
      title: title,
      text: text,
      icon: 'success',
      timer: timer,
      showConfirmButton: false,
      timerProgressBar: true,
    });
  };

  /**
   * Show an alert dialog
   * @param {string} title - The title of the alert
   * @param {string} text - The text content of the alert
   * @param {string} icon - The icon type ('success', 'error', 'warning', 'info', 'question')
   * @param {string} confirmButtonText - Text for confirm button (default: 'OK')
   */
  const alert = (title, text = '', icon = 'info', confirmButtonText = 'OK') => {
    Swal.fire({
      title: title,
      text: text,
      icon: icon,
      confirmButtonText: confirmButtonText,
      confirmButtonColor: '#3085d6',
    });
  };

  /**
   * Show an error alert
   * @param {string} title - The title of the error
   * @param {string} text - The text content of the error
   */
  const error = (title, text = '') => {
    alert(title, text, 'error', 'Đóng');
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
    alert,
    error,
    warning,
    info,
  };
}
