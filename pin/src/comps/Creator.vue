<script setup>
import { ref, computed, onMounted } from 'vue';
import { marked } from 'marked';
import { EditorView, basicSetup } from 'codemirror';
import { markdown } from '@codemirror/lang-markdown';
import { useAuthStore } from '@/store/accounts';
import Alert from '@/Widgets/Alert.vue';
import Modal from '@/Widgets/Modal.vue';
import axios from 'axios';
import Button from '@/Widgets/Button.vue';

const markdownText = ref('');
const mode = ref('editor');
const store = useAuthStore();
const BACKEND = store.BACKEND;
const htmlPreview = computed(() => marked(markdownText.value));
const lineCount = computed(() => markdownText.value.split('\n').length);
const charCount = computed(() => markdownText.value.length);
const title = ref('');
const author = localStorage.getItem('pname')
const editorContainer = ref(null);
const alert_box = ref(null)
const prev_title = ref('');
const pshow = ref(false);
const desc = ref('')
const catagory = ref('')

async function save() {
  let box = alert_box.value;
  if (!title.value) {
    box.show_message(`Please give title.`, { color: 'warning', position: 'bottom' });
    return;
  }
  if(!author){
    box.show_message(`Please <a href='/login'>signin</a> to save!`)
    return
  }
  if (prev_title.value && title.value !== prev_title.value) {
      box.show_message(
        `Can't rename '${prev_title.value}' to '${title.value}' in this session.`,
        { color: 'warning', position: 'bottom' }
      );
      return;
  } else {
      prev_title.value = title.value;
  }
  if (!htmlPreview.value) {
    box.show_message(`Blog is empty. Should contain at least 255 characters...`, { color: 'warning', position: 'bottom' });
    return;
  }
  if (htmlPreview.value.length < 255) {
    box.show_message(`Blog should contain at least 255 characters.`, { color: 'warning', position: 'bottom' });
    return;
  }
  try {
    const response = await axios.post(
      `${BACKEND}/api/save`,
      {
        author: author,
        title: title.value.replace(/ /g, '<.>'),
        blog_text: htmlPreview.value
      }
    );

    box.show_message(`Post created successfully!`, { color: 'success', position: 'bottom' });
  } catch (error) {
    if (error.response) {
      if (error.response.status === 422 && error.response.data.message) {
        let errors = error.response.data.message;
        Object.values(errors).forEach(errArr => {
          errArr.forEach(err => {
            box.show_message(err, { color: 'warning', position: 'bottom' });
          });
        });
      } else if (error.response.data.message) {
        box.show_message(error.response.data.message, { color: 'error', position: 'bottom' });
      } else {
        box.show_message(`Unexpected error occurred.`, { color: 'error', position: 'bottom' });
      }
    } else {
      box.show_message(`Network error. Please try again.`, { color: 'error', position: 'bottom' });
    }
  }
}

async function publish() {
  let box = alert_box.value;
  if (!author){
    box.show_message(`Please <a href='/login'>signin</a> to publish!`)
    return
  }
  if (!title.value) {
    box.show_message(`Please give title.`, { color: 'warning', position: 'bottom' });
    pshow.value = false
    return;
  }
  if(title.value.includes('<.>')){
    box.show_message(`Title should not contain '<.>'`, { color: 'warning', position: 'bottom' });
    pshow.value = false
    return;
  }
  if (prev_title.value && title.value !== prev_title.value) {
      box.show_message(
        `Can't rename '${prev_title.value}' to '${title.value}' in this session.`,
        { color: 'warning', position: 'bottom' }
      );
    pshow.value = false
      return;
  } else {
      prev_title.value = title.value.replace(/ /g, '<.>');
  }
  if (!htmlPreview.value) {
    box.show_message(`Blog is empty. Should contain at least 255 characters...`, { color: 'warning', position: 'bottom' });
    pshow.value = false
    return;
  }
  if (htmlPreview.value.length < 255) {
    box.show_message(`Blog should contain at least 255 characters.`, { color: 'warning', position: 'bottom' });
    pshow.value = false
    return;
  }
  try {
    const response = await axios.post(
      `${BACKEND}/api/publish`,
      {
        author: author,
        title: title.value.replace(/ /g, '<.>'),
        blog_text: htmlPreview.value,
        description: desc.value,
        catagory: catagory.value
      }
    );
    console.log(catagory.value)
    pshow.value = false
    box.show_message(`Post published successfully!`, { color: 'success', position: 'bottom' });
  } catch (error) {
      pshow.value = false
    if (error.response) {
      if (error.response.status === 422 && error.response.data.message) {
        let errors = error.response.data.message;
        Object.values(errors).forEach(errArr => {
          errArr.forEach(err => {
            box.show_message(err, { color: 'warning', position: 'bottom' });
          });
        });
      } else if (error.response.data.message) {
        box.show_message(error.response.data.message, { color: 'error', position: 'bottom' });
      } else {
        box.show_message(`Unexpected error occurred.`, { color: 'error', position: 'bottom' });
      }
    } else {
      box.show_message(`Network error. Please try again.`, { color: 'error', position: 'bottom' });
    }
  }
}
const blogCategories = [
  "Technology",
  "Programming / Development",
  "Design & UI/UX",
  "Business & Startups",
  "Finance & Investment",
  "Education & Learning",
  "Health & Fitness",
  "Food & Cooking",
  "Travel",
  "Lifestyle",
  "Fashion & Beauty",
  "Parenting & Family",
  "Science & Research",
  "Entertainment (Movies, Music, Gaming)",
  "Sports",
  "Politics & Current Affairs",
  "Personal Growth / Motivation",
  "Productivity & Work",
  "Environment & Nature",
  "Books & Literature",
  "AI & Machine Learning",
  "Web3 & Blockchain",
  "Reviews",
  "Photography",
  "Art & Creativity",
  "History & Culture",
  "Spirituality & Religion"
];

onMounted(() => {
  new EditorView({
    doc: markdownText.value,
    extensions: [
      basicSetup,
      markdown(),
      EditorView.updateListener.of((update) => {
        if (update.docChanged) {
          markdownText.value = update.state.doc.toString();
        }
      }),
      EditorView.theme({
        "&": { height: "100%", fontSize: "16px", background: "#fff" },
        ".cm-content": { padding: "1rem", fontFamily: "monospace" },
        ".cm-line": { lineHeight: "1.6" },
        "&.cm-editor": { border: "1px solid #f59e0b", borderRadius: "8px" },
      }),
    ],
    parent: editorContainer.value,
  });
});
</script>

<template>
  <div class="w-full h-screen flex flex-col font-serif bg-gray-50">
    <div class="flex flex-col sm:flex-row justify-between items-center p-4 bg-amber-200 shadow-md gap-2 sm:gap-4">
      <p class="text-4xl font-bold leading-tight">Create</p>

      <div class="flex flex-row gap-2">
        <input 
          v-model="title"
          name="title" 
          type="text" 
          placeholder="Title... *"
          class="w-full sm:w-64 border border-amber-400 rounded px-3 py-2  bg-white
                 focus:outline-none focus:ring-2 focus:ring-amber-400"
        />
        <button class="bg-amber-600 text-white font-semibold px-6 py-[9px] rounded-sm
                       hover:bg-amber-700 transition shadow-lg font-serif"
                @click="save">
          Save
        </button>
        <button class="bg-transparent border border-amber-600 text-amber-600 font-semibold
                       rounded-sm hover:bg-amber-600 hover:text-white transition shadow-inner
                       font-serif px-6 py-[9px]"
                @click="pshow = true">
          Publish
        </button>
      </div>

      <div class="flex flex-row gap-2 items-center">
        <select 
          v-model="mode" 
          class="bg-white border border-amber-400 text-amber-900 px-3 py-1 rounded-md focus:outline-none focus:ring-2 focus:ring-amber-400"
        >
          <option value="editor">Editor</option>
          <option value="preview">Preview</option>
        </select>
        <div class="text-amber-900 font-semibold">
          Lines: {{ lineCount }} | Chars: {{ charCount }}
        </div>
      </div>
    </div>

    <div class="flex-1 overflow-auto">
      <div v-show="mode === 'editor'" ref="editorContainer" class="h-full"></div>
      <div 
        v-show="mode === 'preview'" 
        class="preview-container flex justify-center px-2 py-8 bg-gray-100"
      >
        <div class="preview max-w-3xl w-full bg-white shadow-lg rounded-lg overflow-hidden">
          <div class="bg-amber-600 px-6 py-4">
            <h1 class="text-white text-2xl font-bold">{{ title || "Untitled Article" }}</h1>
          </div>
          <div 
            v-html="htmlPreview" 
            class="preview-content px-8 py-6 text-gray-800 leading-relaxed"
          ></div>
        </div>
      </div>
    </div>
  </div>
  <Alert ref="alert_box"></Alert>
  <Modal 
    v-model="pshow"
    title="Publish Blog"
  >
    <div class="flex flex-col gap-4">
      <textarea 
        class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-amber-400"
        placeholder="Write a short description..."
        v-model="desc"
      ></textarea>
      <p>{{ catagory }}</p>
      <select v-model="catagory" class="border rounded p-2">
          <option disabled value="">-- Select Category --</option>
          <option v-for="cat in blogCategories" :key="cat" :value="cat">
            {{ cat }}
          </option>
        </select>

      <div class="flex gap-3">
        <Button btn="p" class="w-1/2 py-2" @click="publish">
          Publish
        </Button>
        <Button class="w-1/2 py-2" @click="pshow=false">
          Cancel
        </Button>
      </div>
    </div>
  </Modal>
</template>

<style scoped>
.preview-container {
  min-height: 100%;
}

:deep(.preview-content h1) { font-size: 2rem; font-weight: bold; margin: 1rem 0; }
:deep(.preview-content h2) { font-size: 1.75rem; font-weight: bold; margin: 0.75rem 0; }
:deep(.preview-content h3) { font-size: 1.5rem; font-weight: bold; margin: 0.5rem 0; }

:deep(.preview-content p) { font-size: 1.05rem; margin: 0.75rem 0; line-height: 1.7; }

:deep(.preview-content ul) { list-style-type: disc; margin-left: 1.5rem; }
:deep(.preview-content ol) { list-style-type: decimal; margin-left: 1.5rem; }
:deep(.preview-content li) { margin: 0.4rem 0; }

:deep(.preview-content blockquote) {
  border-left: 4px solid #ccc;
  padding-left: 1rem;
  font-style: italic;
  color: #555;
  margin: 1rem 0;
}

:deep(.preview-content pre) {
  background: #f8f8f8;
  padding: 0.75rem;
  border-radius: 6px;
  overflow-x: auto;
  margin: 1rem 0;
}

:deep(.preview-content code) {
  background: #f1f1f1;
  padding: 0.2rem 0.4rem;
  border-radius: 4px;
  font-size: 0.95rem;
}
</style>
