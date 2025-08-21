<script setup>
import { useForm, router } from '@inertiajs/vue3'
import { useToast } from 'vue-toastification'
import { ref } from 'vue';

const toast = useToast();

const form = useForm({
    name: '',
})

function submit() {
    router.post('/tasks', form, {
        onSuccess: () => {
            toast.success('Task Added Successfully!')
            form.reset();
        }
    });
}

const props = defineProps(['tasks', 'finished', 'totalPendingTask', 'totalFinishedTask']);

function formattedStatus(status) {
    if (!status) return '';
    return status.charAt(0).toUpperCase() + status.slice(1);
}

const finishTask = (taskId) => {
    router.put(`/tasks/${taskId}/finish`, {}, {
        onSuccess: () => {
            toast.success('Task Finished Successfully!');
        },
        onError: () => {
            toast.error('Attempting to finish task failed!');
        }
    })
}

const deleteTask = (taskId) => {
    router.delete(`/tasks/${taskId}`, {}, {
        onSuccess: () => {
            props.tasks = props.tasks.filter(task => task.id !== taskId);
            props.finished = props.finished.filter(task => task.id !== taskId);
            toast.success('Task Deleted Successfully!');
        }
    })
}
</script>

<template>
    <main class="flex justify-center items-center h-screen bg-[#FAF9F6]">
        <div class="grid grid-cols-3 gap-5">
            <!-- Add Task -->
            <section class="flex flex-col gap-2 shadow-2xl bg-white h-[70vh] rounded w-[30vw]">
                <div class="bg-blue-400 h-1/2 rounded flex justify-center items-center">
                    <img 
                        :src="'/Images/SVG/create-task.svg'" 
                        alt="Create Task"
                        class="w-full h-40 p-5"
                    >
                </div>
                <div class="h-1/2 px-5 py-3">
                    <h3 class="font-bold text-lg">Create Task</h3>
                    <p>Set up your next task with clarity</p>

                    <div class="fles items-center w-full justify-center mt-10">
                        <form @submit.prevent="submit" class="">
                            <input  
                                type="text" 
                                id="task" 
                                name="task" 
                                placeholder="Create Task"
                                class="w-full p-3 mb-2 border rounded"
                                v-model="form.name"
                            >

                            <div class="flex justify-end">
                                <button 
                                    type="submit"
                                    class="p-3 rounded bg-blue-500 text-white hover:bg-blue-700 transition-all duration-300"
                                >
                                    Create Task
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </section>

            <!-- Pending Task -->
            <section class="flex flex-col gap-2 shadow-2xl bg-white h-[70vh] rounded">
                <div class="bg-blue-400 h-1/2 rounded flex justify-center items-center">
                    <img 
                        :src="'/Images/SVG/pending-task.svg'" 
                        alt="Pending Task"
                        class="w-full h-48 p-5"
                    >
                </div>
                <div class="h-1/2 px-5 py-3">
                    <div class="flex justify-between">
                        <div>
                            <h1 class="font-bold text-lg">Pending Task</h1>
                            <p class="mb-5">Keep an eye on your unfinished tasks</p>
                        </div>
                        <div class="bg-blue-500 h-10 w-10 flex justify-center items-center font-bold text-white rounded-full">
                            <p>{{ totalPendingTask }}</p>
                        </div>
                    </div>
                    
                    

                    <div 
                        v-if="tasks.length === 0"
                        class="flex justify-center items-center"
                    >
                        <p class="text-gray-500">No Pending Result</p>
                    </div>

                    <div v-else class="max-h-36 overflow-y-scroll pr-2">
                        <ul>
                            <li 
                                v-for="(task, index) 
                                in props.tasks" 
                                :key="index"
                                class=""
                            >   
                                <div class="flex justify-between py-2 px-3 border rounded-2xl mb-2">
                                    <p class="text-sm font-medium text-gray-900 flex-1 truncate">{{ task.name }}</p>
                                    <span 
                                        class="text-xs font-medium  bg-amber-100 text-amber-700 border border-amber-700 px-3 flex justify-center items-center rounded-2xl "
                                    >
                                        {{ formattedStatus(task.status) }}
                                    </span>

                                    <div class="flex justify-end gap-1 flex-1">
                                        <!-- Finish Task Button-->
                                        <button @click="finishTask(task.id)">
                                            <img 
                                            :src="'/Images/SVG/check-circle.svg'" 
                                            alt="Circle Check"
                                            class="h-5 w-5 hover:cursor-pointer"
                                        >

                                        </button>

                                        <!-- Delete Button -->
                                        <button @click="deleteTask(task.id)">
                                            <img 
                                                :src="'/Images/SVG/x-circle.svg'" 
                                                alt="Circle X"
                                                class="h-5 w-5 hover:cursor-pointer"
                                            >
                                        </button>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </section>

            <!-- Completed Task -->
            <section class="flex flex-col gap-2 shadow-2xl bg-white h-[70vh] rounded">
                <div class="bg-blue-400 h-1/2 rounded flex justify-center items-center">
                    <img 
                        :src="'/Images/SVG/completed-task.svg'" 
                        alt="Completed Task"
                        class="w-full h-48 p-5"
                    >
                </div>
                <div class="h-1/2 px-5 py-3">
                    <div class="flex justify-between">
                        <div>
                            <h1 class="font-bold">Finished Task</h1>
                            <p class="mb-5">Review everything you’ve accomplished</p>
                        </div>
                        <div class="bg-blue-500 h-10 w-10 flex justify-center items-center font-bold text-white rounded-full">
                            <p>{{ totalFinishedTask }}</p>
                        </div>
                    
                    </div>
                    
                    
                    <div 
                        v-if="finished.length === 0"
                        class="flex justify-center items-center"
                    >
                        <p class="text-gray-400">No Finished Task</p>
                    </div>

                    <div v-else class=" max-h-36 overflow-y-scroll pr-2">
                        <ul>
                            <li 
                                v-for="(finish, index) 
                                in props.finished" 
                                :key="index"
                                class=""
                            >   
                                <div class="flex justify-between py-2 px-3 border rounded-2xl mb-2">
                                    <p class="text-sm font-medium text-gray-900 flex-1">{{ finish.name }}</p>
                                    <span 
                                        class="text-xs font-medium  bg-green-100 text-green-700 border border-green-700 px-3 flex justify-center items-center rounded-2xl "
                                    >
                                        {{ formattedStatus(finish.status) }}
                                    </span>

                                    <div class="flex justify-end flex-1">
                                        <!-- Delete Button -->
                                        <button @click="deleteTask(finish.id)">
                                            <img 
                                                :src="'/Images/SVG/x-circle.svg'" 
                                                alt="Circle X"
                                                class="h-5 w-5 hover:cursor-pointer"
                                            >
                                        </button>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </section>
        </div>
    </main>
</template>