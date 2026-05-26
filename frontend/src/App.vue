<script setup>
import { ref, onMounted } from "vue";
import axios from "axios";
const tasks = ref([]);
const task = ref("");
const loadtask = async () => {
  const res = await axios.get(
    "http://localhost/fullstack-todo/backend/get.php",
  );
  tasks.value = res.data;
};
const addtask = async () => {
  if (!task.value.trim()) return;
  await axios.post("http://localhost/fullstack-todo/backend/add.php", {
    task: task.value,
  });
  task.value = "";
  loadtask();
};
const deleteTask = async (id) => {
  await axios.get(
    `http://localhost/fullstack-todo/backend/delete.php?id=${id}`,
  );
  loadtask();
};

const editTask = async (item) => {
  const newtask = prompt("Edit Task", item.task);
  if (!newtask) return;
  await axios.post("http://localhost/fullstack-todo/backend/edit.php", {
    task: newtask,
    id: item.id,
  });
  loadtask();
};
onMounted(() => {
  loadtask();
});
</script>
<template>
  <div class="min-h-screen bg-gradient-to-br from-gray-100 to-violet-100 p-10">
    <div class="max-w-md mx-auto bg-white shadow-xl rounded-xl p-5">
      <h1 class="mb-5 text-3xl font-bold">To DoList</h1>
      <div class="flex justify-between mb-3">
        <input
          @keyup.enter="addtask"
          type="text"
          v-model="task"
          placeholder="Enter Task"
          class="bg-gray-100 flex-1 px-2 py-1 rounded-lg mr-4 shadow"
        />
        <button
          class="bg-blue-300 p-1 rounded-xl hover:bg-blue-400 transition duration-300"
          @click="addtask"
        >
          ADD
        </button>
      </div>
      <div
        v-for="item in tasks"
        :key="item.id"
        class="bg-gray-100 mb-2 p-2 rounded"
      >
        <p class="text-xl text-gray-500 mt-4 pt-2">{{ item.task }}</p>
        <div class="flex justify-end pb-3">
          <button
            class="bg-red-400 p-1 rounded-lg text-white hover:translate-x-2 transition duration-300"
            @click="deleteTask(item.id)"
          >
            Delete
          </button>
          <button
            class="bg-yellow-400 mx-2 p-1 rounded hover:bg-yellow-300 transition duration-300 text-gray-600"
            @click="editTask(item, item.id)"
          >
            Edit
          </button>
        </div>
      </div>
    </div>
  </div>
</template>
