import { ref } from 'vue';

export function useWards(provinces, wards) {
  const filteredWards = ref([]);

  const loadWards = provinceId => {
    if (!provinceId) {
      filteredWards.value = [];
      return '';
    }

    // Find the selected province to get its province_code
    const selectedProvince = provinces.find(p => p.id == provinceId);
    if (selectedProvince) {
      // Filter wards by province_code
      filteredWards.value = wards.filter(
        ward => ward.province_code === selectedProvince.province_code
      );
    } else {
      filteredWards.value = [];
    }

    return ''; // Reset ward selection
  };

  return {
    filteredWards,
    loadWards,
  };
}
