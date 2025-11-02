/**
 * Composable để xử lý việc transfer items giữa các components qua drag & drop
 *
 * @param {Object} options - Configuration options
 * @param {Function} options.onItemMoved - Callback khi item được move thành công
 * @param {Function} options.onItemRemoved - Callback khi item được remove từ source
 * @param {Function} options.validateItem - Function để validate item trước khi move (optional)
 * @param {Boolean} options.enableLogging - Enable console logging for debugging (default: false)
 * @returns {Object} - Methods và state để sử dụng trong components
 */
export function useItemTransfer(options = {}) {
  const {
    onItemMoved = null,
    onItemRemoved = null,
    validateItem = null,
    enableLogging = false,
  } = options;

  // Source types constants
  const SOURCE_TYPES = {
    RESOURCE: 'from-resource',
    GROUP: 'from-group',
    CUSTOM: 'from-custom', // For custom source types
  };

  /**
   * Khởi tạo drag start event với metadata
   *
   * @param {Event} event - Drag event
   * @param {Object} item - Item data to transfer
   * @param {String} sourceType - Type of source (use SOURCE_TYPES)
   * @param {Object} metadata - Additional metadata (e.g., groupIndex, itemIndex)
   */
  const startDrag = (
    event,
    item,
    sourceType = SOURCE_TYPES.RESOURCE,
    metadata = {}
  ) => {
    try {
      event.dataTransfer.setData('application/json', JSON.stringify(item));
      event.dataTransfer.setData('text/plain', sourceType);
      event.dataTransfer.effectAllowed = 'move';

      // Store metadata if provided
      if (metadata.groupIndex !== undefined) {
        event.dataTransfer.setData(
          'group-index',
          metadata.groupIndex.toString()
        );
      }
      if (metadata.itemIndex !== undefined) {
        event.dataTransfer.setData('item-index', metadata.itemIndex.toString());
      }

      // Store custom metadata
      if (metadata.custom) {
        Object.keys(metadata.custom).forEach(key => {
          event.dataTransfer.setData(
            `custom-${key}`,
            JSON.stringify(metadata.custom[key])
          );
        });
      }
    } catch (error) {
      // Silently handle error
    }
  };

  /**
   * Parse data từ drag event
   *
   * @param {Event} event - Drop event
   * @returns {Object|null} - Parsed data or null if error
   */
  const parseDragData = event => {
    try {
      const itemData = JSON.parse(
        event.dataTransfer.getData('application/json')
      );
      const sourceType = event.dataTransfer.getData('text/plain');

      const metadata = {
        sourceType,
        groupIndex: null,
        itemIndex: null,
        custom: {},
      };

      // Parse metadata
      const groupIndex = event.dataTransfer.getData('group-index');
      const itemIndex = event.dataTransfer.getData('item-index');

      if (groupIndex) {
        metadata.groupIndex = parseInt(groupIndex);
      }
      if (itemIndex) {
        metadata.itemIndex = parseInt(itemIndex);
      }

      // Parse custom metadata
      const dataTransfer = event.dataTransfer;
      if (dataTransfer.items) {
        for (let i = 0; i < dataTransfer.items.length; i++) {
          const item = dataTransfer.items[i];
          if (item.type.startsWith('custom-')) {
            const key = item.type.replace('custom-', '');
            try {
              metadata.custom[key] = JSON.parse(
                dataTransfer.getData(item.type)
              );
            } catch (e) {
              // Ignore parsing errors for custom data
            }
          }
        }
      }

      return {
        item: itemData,
        ...metadata,
      };
    } catch (error) {
      return null;
    }
  };

  /**
   * Xử lý drop event - generic handler
   *
   * @param {Event} event - Drop event
   * @param {Object} targetState - Target state object (e.g., groups, items array)
   * @param {Object} config - Configuration
   * @param {Function} config.getItemList - Function to get target list from targetState
   * @param {Function} config.addItem - Function to add item to target
   * @param {Function} config.checkDuplicate - Function to check if item exists (optional)
   * @param {Function} config.removeFromSource - Function to remove from source (optional)
   * @param {String|Array} config.acceptedSources - Accepted source types (default: all)
   * @returns {Object|null} - Transfer result or null
   */
  const handleDrop = (event, targetState, config = {}) => {
    event.preventDefault();

    const {
      getItemList,
      addItem,
      checkDuplicate = (list, item) => list.find(i => i.id === item.id),
      removeFromSource = null,
      acceptedSources = null,
    } = config;

    const parsedData = parseDragData(event);
    if (!parsedData) {
      return null;
    }

    // Check if source is accepted
    if (acceptedSources) {
      const sources = Array.isArray(acceptedSources)
        ? acceptedSources
        : [acceptedSources];
      if (!sources.includes(parsedData.sourceType)) {
        return null;
      }
    }

    // Validate item if validator provided
    if (validateItem && !validateItem(parsedData.item)) {
      return null;
    }

    try {
      const targetList = getItemList(targetState);

      // Check for duplicates
      if (checkDuplicate(targetList, parsedData.item)) {
        return null;
      }

      // Add item to target
      addItem(targetState, parsedData.item);

      // Remove from source if handler provided
      if (
        removeFromSource &&
        parsedData.groupIndex !== null &&
        parsedData.itemIndex !== null
      ) {
        removeFromSource(parsedData.groupIndex, parsedData.itemIndex);
      }

      // Trigger callbacks
      if (onItemMoved) {
        onItemMoved(parsedData.item, parsedData, targetState);
      }

      return {
        success: true,
        item: parsedData.item,
        metadata: parsedData,
      };
    } catch (error) {
      return null;
    }
  };

  /**
   * Xử lý drop để move item từ source sang target list
   * Simplified version for simple list-to-list transfers
   *
   * @param {Event} event - Drop event
   * @param {Ref} targetList - Target list ref
   * @param {Function} onRemoveFromSource - Callback để remove từ source
   * @param {String|Array} acceptedSources - Accepted source types
   * @returns {Boolean} - Success or not
   */
  const handleDropToList = (
    event,
    targetList,
    onRemoveFromSource = null,
    acceptedSources = null
  ) => {
    return (
      handleDrop(event, targetList, {
        getItemList: state => state.value || state,
        addItem: (state, item) => {
          if (state.value) {
            state.value = [...state.value, item];
          } else {
            state.push(item);
          }
        },
        checkDuplicate: (list, item) => list.find(i => i.id === item.id),
        removeFromSource: onRemoveFromSource,
        acceptedSources,
      }) !== null
    );
  };

  /**
   * Remove item from source list by ID
   *
   * @param {Ref} sourceList - Source list ref
   * @param {String|Number} itemId - Item ID to remove
   * @returns {Boolean} - Success or not
   */
  const removeItemFromSource = (sourceList, itemId) => {
    try {
      sourceList.value = sourceList.value.filter(item => item.id !== itemId);

      if (onItemRemoved) {
        onItemRemoved(itemId, sourceList);
      }

      return true;
    } catch (error) {
      return false;
    }
  };

  /**
   * Add item to target list
   *
   * @param {Ref} targetList - Target list ref
   * @param {Object} item - Item to add
   * @param {Boolean} checkDuplicate - Check for duplicates before adding
   * @returns {Boolean} - Success or not
   */
  const addItemToTarget = (targetList, item, checkDuplicate = true) => {
    try {
      if (checkDuplicate) {
        const existing = targetList.value.find(i => i.id === item.id);
        if (existing) {
          return false;
        }
      }

      targetList.value = [...targetList.value, item];

      return true;
    } catch (error) {
      return false;
    }
  };

  return {
    // Constants
    SOURCE_TYPES,

    // Methods
    startDrag,
    parseDragData,
    handleDrop,
    handleDropToList,
    removeItemFromSource,
    addItemToTarget,
  };
}
