import { ref } from 'vue';

export function useWards(provinces, wards, initialProvinceId = null) {
  const filteredWards = ref([]);

  const filterWardsByProvince = provinceId => {
    if (!provinceId) {
      filteredWards.value = [];
      return;
    }

    const selectedProvince = provinces.find(p => p.id == provinceId);
    if (selectedProvince) {
      filteredWards.value = wards.filter(
        ward => ward.province_code === selectedProvince.province_code
      );
    } else {
      filteredWards.value = [];
    }
  };

  /** @param {boolean} resetWard — true khi user đổi tỉnh; false khi khởi tạo trang */
  const loadWards = (provinceId, resetWard = true) => {
    filterWardsByProvince(provinceId);
    return resetWard ? '' : null;
  };

  if (initialProvinceId) {
    filterWardsByProvince(initialProvinceId);
  }

  return {
    filteredWards,
    loadWards,
  };
}
