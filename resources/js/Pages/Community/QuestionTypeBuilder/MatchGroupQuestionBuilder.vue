<template>
  <div>
    <!-- Question Text Editor -->
    <div class="mb-6">
      <RichTextEditor v-model="questionText" placeholder="Nội dung yêu cầu" />
    </div>

    <!-- Resource Data Question -->
    <ResourceDataQuestion
      v-model="resourceItems"
      @add-item="handleAddItemToResource"
      class="mb-8"
    />

    <!-- Answer Builder -->
    <div class="mb-8">
      <label class="block text-lg text-gray-700 mb-3"
        >Cấu hình câu trả lời</label
      >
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
                          @click.stop="
                            removeItemFromGroup(groupIndex, itemIndex)
                          "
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
                          @click.stop="
                            removeItemFromGroup(groupIndex, itemIndex)
                          "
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
  </div>
</template>

<script setup>
import { ref, watch, onMounted } from 'vue';
import { useItemTransfer } from '@/composables/useItemTransfer';
import ResourceDataQuestion from '@/Pages/Community/Questions/ResourceDataQuestion.vue';
import RichTextEditor from '@/Components/RichTextEditor.vue';
import { useMatchedGroupSerializer } from '@/composables/serializers/MatchedGroupSerializer.js';

const props = defineProps({
  initialData: {
    type: Object,
    default: () => ({
      question_data: {},
      correct_answer: {},
    }),
  },
});

// Initialize serializer
const serializer = useMatchedGroupSerializer();

// Internal state
const questionText = ref('');
const resourceItems = ref([]);
const groups = ref([
  {
    id: 'group_1',
    name: '',
    items: [],
  },
]);

const isDraggingOver = ref(null);

// Track if component has been initialized
const isInitialized = ref(false);
// Store the last serialized data to compare
const lastSerializedData = ref(null);

// Helper function to serialize current data for comparison
const serializeForComparison = (questionData, correctAnswer) => {
  return JSON.stringify({
    question_data: questionData,
    correct_answer: correctAnswer,
  });
};

// Initialize from props (for edit mode)
onMounted(() => {
  // Get question_text from initialData if available (from parent's question prop)
  if (props.initialData?.question_text !== undefined) {
    questionText.value = props.initialData.question_text || '';
  }

  if (props.initialData?.question_data) {
    const deserialized = serializer.deserialize(
      props.initialData.question_data,
      props.initialData.correct_answer || {}
    );

    if (deserialized) {
      resourceItems.value = deserialized.resourceItems || [];
      groups.value = deserialized.answerBuilderData || [
        {
          id: 'group_1',
          name: '',
          items: [],
        },
      ];
      isInitialized.value = true;
      lastSerializedData.value = serializeForComparison(
        props.initialData.question_data,
        props.initialData.correct_answer || {}
      );
    }
  }
});

// Watch for prop changes (when editing different questions)
// Only reset data if the actual content of question_data or correct_answer changes
watch(
  () => props.initialData,
  newData => {
    // Update question_text if available
    if (newData?.question_text !== undefined) {
      questionText.value = newData.question_text || '';
    }

    if (!newData?.question_data) return;

    // Serialize current props for comparison
    const currentSerialized = serializeForComparison(
      newData.question_data,
      newData.correct_answer || {}
    );

    // Only reset if the actual content has changed (not just the object reference)
    if (
      !isInitialized.value ||
      lastSerializedData.value !== currentSerialized
    ) {
      const deserialized = serializer.deserialize(
        newData.question_data,
        newData.correct_answer || {}
      );

      if (deserialized) {
        resourceItems.value = deserialized.resourceItems || [];
        groups.value = deserialized.answerBuilderData || [
          {
            id: 'group_1',
            name: '',
            items: [],
          },
        ];
        lastSerializedData.value = currentSerialized;
        isInitialized.value = true;
      }
    }
  },
  { deep: true }
);

// Use ItemTransfer composable
const { startDrag, handleDrop, SOURCE_TYPES } = useItemTransfer({
  enableLogging: false,
  onItemMoved: (item, metadata) => {
    // When item is moved from resource, remove it from resourceItems
    if (metadata.sourceType === SOURCE_TYPES.RESOURCE) {
      resourceItems.value = resourceItems.value.filter(r => r.id !== item.id);
    }
  },
});

// Group management
const addGroup = () => {
  const groupId = `group_${Date.now()}_${Math.random().toString(36).substr(2, 9)}`;
  groups.value.push({
    id: groupId,
    name: '',
    items: [],
  });
};

const removeGroup = groupIndex => {
  if (groups.value.length > 1) {
    const group = groups.value[groupIndex];
    // Return items to resourceItems
    if (group.items && group.items.length > 0) {
      group.items.forEach(item => {
        const existingItem = resourceItems.value.find(r => r.id === item.id);
        if (!existingItem) {
          resourceItems.value.push(item);
        }
      });
    }
    groups.value.splice(groupIndex, 1);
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
        state.groups.value[state.groupIndex].items.push({
          id: item.id,
          type: item.type,
          content: item.content,
          preview_url: item.preview_url,
          url: item.url || item.content,
          original_name: item.original_name,
          media_id: item.media_id,
          media_path: item.media_path,
          filename: item.filename,
        });
      },
      checkDuplicate: (list, item) => list.find(i => i.id === item.id),
      removeFromSource: (sourceGroupIndex, sourceItemIndex) => {
        if (sourceGroupIndex !== groupIndex && sourceGroupIndex !== null) {
          groups.value[sourceGroupIndex].items.splice(sourceItemIndex, 1);
        }
      },
      acceptedSources: [SOURCE_TYPES.RESOURCE, SOURCE_TYPES.GROUP],
    }
  );
};

// Remove item from group
const removeItemFromGroup = (groupIndex, itemIndex) => {
  const item = groups.value[groupIndex].items[itemIndex];
  groups.value[groupIndex].items.splice(itemIndex, 1);

  // Return item to resourceItems if not already exists
  const existingItem = resourceItems.value.find(r => r.id === item.id);
  if (!existingItem) {
    resourceItems.value.push(item);
  }
};

// Handle drag start from group item
const onDragStartFromGroup = (event, item, groupIndex, itemIndex) => {
  startDrag(event, item, SOURCE_TYPES.GROUP, {
    groupIndex,
    itemIndex,
  });
};

// Handle add item to resource (when dragging back from group)
const handleAddItemToResource = data => {
  if (groups.value && Array.isArray(groups.value)) {
    if (
      data.groupIndex !== null &&
      data.itemIndex !== null &&
      groups.value[data.groupIndex]
    ) {
      groups.value[data.groupIndex].items.splice(data.itemIndex, 1);
    } else {
      // Fallback: remove by item id from all groups
      groups.value = groups.value.map(group => ({
        ...group,
        items: group.items.filter(groupItem => groupItem.id !== data.item.id),
      }));
    }
  }
};

// Handle image load error
const handleImageError = event => {
  event.target.src =
    'data:image/svg+xml,%3Csvg xmlns="http://www.w3.org/2000/svg" width="112" height="112"%3E%3Crect fill="%23f3f4f6" width="112" height="112"/%3E%3Ctext x="50%25" y="50%25" dominant-baseline="middle" text-anchor="middle" fill="%239ca3af" font-family="sans-serif" font-size="10"%3ELỗi tải ảnh%3C/text%3E%3C/svg%3E';
};

// Expose method to get formatted data for submission
const getFormattedData = () => {
  const data = serializer.transform(groups.value, resourceItems.value);
  return {
    ...data,
    question_text: questionText.value,
  };
};

defineExpose({
  getFormattedData,
});
</script>

<style scoped>
/* Drag and drop styles */
[class*='border-dashed']:hover {
  border-color: #60a5fa;
  background-color: #eff6ff;
}
</style>
