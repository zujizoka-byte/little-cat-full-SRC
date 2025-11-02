<template>
  <div class="mb-8">
    <label class="block text-lg text-gray-700 mb-3">Cấu hình câu trả lời</label>
    <div class="bg-white rounded-lg border border-gray-200 p-4">
      <div class="flex items-center justify-end mb-4">
        <button
          type="button"
          @click="addGroup"
          class="px-4 py-1 bg-blue-500 text-white text-sm rounded-lg hover:bg-blue-600 transition-colors"
        >
          + Tạo nhóm
        </button>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div
          v-for="(group, groupIndex) in groups"
          :key="groupIndex"
          class="border border-gray-300 rounded-lg p-4 relative"
        >
          <!-- Tag ở góc trên bên trái -->
          <div
            class="absolute top-0 left-0 bg-blue-600 text-white px-3 py-1 rounded-br-lg rounded-tl-lg text-sm font-semibold shadow-md z-10"
          >
            #{{ groupIndex + 1 }}
          </div>

          <!-- Delete button ở góc trên bên phải -->
          <button
            type="button"
            @click="removeGroup(groupIndex)"
            :disabled="groups.length === 1"
            class="absolute top-0 right-0 p-1.5 bg-red-500 text-white rounded-bl-lg rounded-tr-lg hover:bg-red-600 transition-colors flex items-center justify-center disabled:opacity-50 disabled:cursor-not-allowed z-10"
            title="Xóa nhóm"
          >
            <svg
              class="w-3 h-3"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M6 18L18 6M6 6l12 12"
              ></path>
            </svg>
          </button>

          <div class="space-y-3 pt-8">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">
                Tên nhóm <span class="text-red-500">*</span>
              </label>
              <input
                v-model="group.name"
                type="text"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                placeholder="Ví dụ: Có vần 'an'"
                @input="updateModelValue"
              />
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">
                Nội dung (kéo thả từ dữ liệu nguồn)
              </label>
              <div
                class="min-h-20 border-2 border-dashed border-gray-300 rounded-lg p-4 transition-colors"
                :class="{
                  'border-blue-400 bg-blue-50': isDraggingOver === groupIndex,
                }"
                @drop="onDrop($event, groupIndex)"
                @dragover.prevent
                @dragenter.prevent="isDraggingOver = groupIndex"
                @dragleave.prevent="isDraggingOver = null"
              >
                <div
                  v-if="group.items.length === 0"
                  class="text-gray-500 text-center"
                >
                  Kéo thả từ dữ liệu nguồn vào đây
                </div>
                <div v-else class="flex flex-wrap gap-2">
                  <div
                    v-for="(item, itemIndex) in group.items"
                    :key="itemIndex"
                    class="flex items-center space-x-1"
                  >
                    <!-- Text content -->
                    <div
                      v-if="item.type === 'text'"
                      class="bg-green-100 text-green-800 px-3 py-2 rounded-lg text-center flex items-center space-x-2 cursor-move"
                      :draggable="true"
                      @dragstart="
                        onDragStartFromGroup(
                          $event,
                          item,
                          groupIndex,
                          itemIndex
                        )
                      "
                    >
                      <span class="text-lg font-medium">{{
                        item.content
                      }}</span>
                      <button
                        type="button"
                        @click.stop="removeItemFromGroup(groupIndex, itemIndex)"
                        class="bg-red-500 text-white rounded-full w-5 h-5 flex items-center justify-center text-xs hover:bg-red-600 transition-colors"
                        title="Xóa"
                      >
                        ×
                      </button>
                    </div>
                    <!-- Image content -->
                    <div
                      v-else
                      class="relative cursor-move"
                      :draggable="true"
                      @dragstart="
                        onDragStartFromGroup(
                          $event,
                          item,
                          groupIndex,
                          itemIndex
                        )
                      "
                    >
                      <img
                        :src="item.url || item.content"
                        :alt="item.original_name || `Ảnh ${itemIndex + 1}`"
                        class="w-20 h-20 object-contain rounded-lg border-2 border-green-300 bg-green-50"
                        @error="handleImageError"
                      />
                      <button
                        type="button"
                        @click.stop="removeItemFromGroup(groupIndex, itemIndex)"
                        class="absolute -top-1 -right-1 bg-red-500 text-white rounded-full w-5 h-5 flex items-center justify-center text-xs hover:bg-red-600 transition-colors"
                        title="Xóa"
                      >
                        ×
                      </button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div v-if="groups.length === 0" class="text-center py-8 text-gray-500">
        Chưa có nhóm nào. Nhấn "Tạo nhóm" để bắt đầu.
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, watch } from 'vue';
import { useItemTransfer } from '@/composables/useItemTransfer';

const props = defineProps({
  modelValue: {
    type: Array,
    default: () => [],
  },
  resourceItems: {
    type: Array,
    default: () => [],
  },
});

const emit = defineEmits([
  'update:modelValue',
  'remove-from-resource',
  'return-to-resource',
]);

const isDraggingOver = ref(null);

// Use ItemTransfer composable
const { startDrag, handleDrop, SOURCE_TYPES } = useItemTransfer({
  enableLogging: false,
  onItemMoved: (item, metadata) => {
    // When item is moved from resource, emit event to remove it from source
    if (metadata.sourceType === SOURCE_TYPES.RESOURCE) {
      emit('remove-from-resource', item.id);
    }
  },
});

// Initialize groups from modelValue or create empty array
const groups = ref(
  props.modelValue && props.modelValue.length > 0
    ? JSON.parse(JSON.stringify(props.modelValue))
    : [
        {
          id: 'group_1',
          name: '',
          items: [],
        },
      ]
);

// Watch for external changes to modelValue
watch(
  () => props.modelValue,
  newValue => {
    if (newValue && newValue.length > 0) {
      groups.value = JSON.parse(JSON.stringify(newValue));
    }
  },
  { deep: true }
);

// Update modelValue when groups change
const updateModelValue = () => {
  emit('update:modelValue', groups.value);
};

// Add new group
const addGroup = () => {
  const groupId = `group_${groups.value.length + 1}`;
  groups.value.push({
    id: groupId,
    name: '',
    items: [],
  });
  updateModelValue();
};

// Remove group
const removeGroup = groupIndex => {
  if (groups.value.length > 1) {
    groups.value.splice(groupIndex, 1);
    updateModelValue();
  }
};

// Handle drop event
const onDrop = (event, groupIndex) => {
  event.preventDefault();
  isDraggingOver.value = null;

  handleDrop(
    event,
    { groupIndex, groups },
    {
      getItemList: state => state.groups.value[state.groupIndex].items,
      addItem: (state, item) => {
        // Map item properties to ensure consistency
        state.groups.value[state.groupIndex].items.push({
          id: item.id,
          type: item.type,
          content: item.content,
          url: item.url || item.content,
          original_name: item.original_name,
          media_id: item.media_id,
          media_path: item.media_path,
          filename: item.filename,
        });
        updateModelValue();
      },
      checkDuplicate: (list, item) => list.find(i => i.id === item.id),
      removeFromSource: (sourceGroupIndex, sourceItemIndex) => {
        // Only remove if dropping in a different group
        if (sourceGroupIndex !== groupIndex && sourceGroupIndex !== null) {
          groups.value[sourceGroupIndex].items.splice(sourceItemIndex, 1);
          updateModelValue();
        }
      },
      acceptedSources: [SOURCE_TYPES.RESOURCE, SOURCE_TYPES.GROUP],
    }
  );

  // The composable will handle emitting remove-from-resource via onItemMoved callback
  // If drop failed (duplicate, invalid source, etc.), handleDrop returns null silently
};

// Remove item from group
const removeItemFromGroup = (groupIndex, itemIndex) => {
  const item = groups.value[groupIndex].items[itemIndex];
  groups.value[groupIndex].items.splice(itemIndex, 1);
  updateModelValue();

  // Emit event to return item to resourceItems
  emit('return-to-resource', item);
};

// Handle drag start from group item
const onDragStartFromGroup = (event, item, groupIndex, itemIndex) => {
  startDrag(event, item, SOURCE_TYPES.GROUP, {
    groupIndex,
    itemIndex,
  });
};

// Handle image load error
const handleImageError = event => {
  event.target.src =
    'data:image/svg+xml,%3Csvg xmlns="http://www.w3.org/2000/svg" width="112" height="112"%3E%3Crect fill="%23f3f4f6" width="112" height="112"/%3E%3Ctext x="50%25" y="50%25" dominant-baseline="middle" text-anchor="middle" fill="%239ca3af" font-family="sans-serif" font-size="10"%3ELỗi tải ảnh%3C/text%3E%3C/svg%3E';
};

// Expose groups for parent access if needed
defineExpose({
  groups,
  updateModelValue,
});
</script>

<style scoped>
/* Drag and drop styles */
[class*='border-dashed']:hover {
  border-color: #60a5fa;
  background-color: #eff6ff;
}
</style>
