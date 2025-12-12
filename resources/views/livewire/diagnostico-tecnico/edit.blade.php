<div class="flex h-full w-full flex-1 flex-col gap-4">
    @if (session('error'))
        <div class="rounded-lg bg-red-50 dark:bg-red-900/20 p-4 border border-red-200 dark:border-red-800">
            <p class="text-sm text-red-800 dark:text-red-200">{{ session('error') }}</p>
        </div>
    @endif

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">
                {{ $applicant->diagnostico_tecnico ? 'Editar' : 'Crear' }} Diagnóstico Técnico
            </h1>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                Beneficiario: {{ $applicant->postulante_nombre }} (CI: {{ $applicant->postulante_ci }})
            </p>
        </div>
        <div class="flex gap-2">
            <flux:button variant="ghost" href="{{ route('applicants.show', $applicant) }}" wire:navigate>
                Cancelar
            </flux:button>
        </div>
    </div>

    <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-zinc-900">
        <div x-data="diagnosticoEditorPage()">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Contenido del Diagnóstico Técnico
            </label>

            <!-- Toolbar -->
            <div class="flex flex-wrap gap-1 p-2 bg-gray-100 dark:bg-zinc-800 border border-gray-300 dark:border-gray-600 rounded-t-lg">
                <button type="button" @click="execCommand('bold')" class="p-2 hover:bg-gray-200 dark:hover:bg-zinc-700 rounded" title="Negrita">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M5 3h5a4 4 0 014 4 4 4 0 01-4 4H5V3zm0 8h6a4 4 0 014 4 4 4 0 01-4 4H5v-8z"/>
                    </svg>
                </button>
                <button type="button" @click="execCommand('italic')" class="p-2 hover:bg-gray-200 dark:hover:bg-zinc-700 rounded" title="Cursiva">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M8 3h8v2h-3l-4 10h3v2H4v-2h3l4-10H8V3z"/>
                    </svg>
                </button>
                <button type="button" @click="execCommand('underline')" class="p-2 hover:bg-gray-200 dark:hover:bg-zinc-700 rounded" title="Subrayado">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10 2a5 5 0 00-5 5v4a5 5 0 0010 0V7a5 5 0 00-5-5zm-3 5a3 3 0 016 0v4a3 3 0 01-6 0V7zm-3 11h12v2H4v-2z"/>
                    </svg>
                </button>
                <div class="w-px bg-gray-300 dark:bg-gray-600 mx-1"></div>
                <button type="button" @click="execCommand('formatBlock', '<h3>')" class="p-2 hover:bg-gray-200 dark:hover:bg-zinc-700 rounded" title="Título">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M3 4h2v5h6V4h2v12h-2v-5H5v5H3V4zm14 0h-2v12h2V4z"/>
                    </svg>
                </button>
                <button type="button" @click="execCommand('insertUnorderedList')" class="p-2 hover:bg-gray-200 dark:hover:bg-zinc-700 rounded" title="Lista">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M3 5h2v2H3V5zm0 4h2v2H3V9zm0 4h2v2H3v-2zM7 5h10v2H7V5zm0 4h10v2H7V9zm0 4h10v2H7v-2z"/>
                    </svg>
                </button>
                <button type="button" @click="createLink()" class="p-2 hover:bg-gray-200 dark:hover:bg-zinc-700 rounded" title="Enlace">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M12.586 4.586a2 2 0 112.828 2.828l-3 3a2 2 0 01-2.828 0 1 1 0 00-1.414 1.414 4 4 0 005.656 0l3-3a4 4 0 00-5.656-5.656l-1.5 1.5a1 1 0 101.414 1.414l1.5-1.5zm-5 5a2 2 0 012.828 0 1 1 0 101.414-1.414 4 4 0 00-5.656 0l-3 3a4 4 0 105.656 5.656l1.5-1.5a1 1 0 10-1.414-1.414l-1.5 1.5a2 2 0 11-2.828-2.828l3-3z"/>
                    </svg>
                </button>
                <div class="w-px bg-gray-300 dark:bg-gray-600 mx-1"></div>
                <button type="button" @click="insertImage()" class="p-2 hover:bg-gray-200 dark:hover:bg-zinc-700 rounded" title="Insertar Imagen">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"/>
                    </svg>
                </button>
            </div>

            <!-- Editor WYSIWYG -->
            <div
                x-ref="editor"
                contenteditable="true"
                @input="updateContent()"
                class="w-full min-h-[500px] px-4 py-3 border border-gray-300 dark:border-gray-600 border-t-0 rounded-b-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-zinc-800 dark:text-white overflow-y-auto prose dark:prose-invert max-w-none"
                style="outline: none;"
            ></div>

            <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                Escriba directamente en el editor. Use la barra de herramientas para dar formato al texto o insertar imágenes.
            </p>

            <div class="flex gap-2 justify-end mt-4">
                <flux:button variant="ghost" href="{{ route('applicants.show', $applicant) }}" wire:navigate>
                    Cancelar
                </flux:button>
                <button
                    type="button"
                    @click="saveContent()"
                    class="px-4 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 rounded-lg transition-colors"
                >
                    Guardar Diagnóstico
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function diagnosticoEditorPage() {
    return {
        localContent: '',

        init() {
            // Get initial content from Livewire
            const initialContent = @js($diagnostico_tecnico ?? '');

            // Initialize editor with content
            const editor = this.$refs.editor;
            if (initialContent) {
                editor.innerHTML = initialContent;
                this.localContent = initialContent;
            } else {
                editor.innerHTML = '<p>Escriba aquí el diagnóstico técnico del beneficiario...</p>';
                this.localContent = '';
            }
        },

        updateContent() {
            // Update local content from contenteditable
            this.localContent = this.$refs.editor.innerHTML;
        },

        saveContent() {
            // Force update content before saving
            this.updateContent();

            // Send content to Livewire and save
            this.$wire.set('diagnostico_tecnico', this.localContent).then(() => {
                this.$wire.save();
            });
        },

        execCommand(command, value = null) {
            // Focus the editor first
            this.$refs.editor.focus();

            // Execute the command
            if (value) {
                document.execCommand(command, false, value);
            } else {
                document.execCommand(command, false, null);
            }

            // Update content
            this.updateContent();
        },

        createLink() {
            const url = prompt('Ingrese la URL:');
            if (url) {
                this.execCommand('createLink', url);
            }
        },

        insertImage() {
            const input = document.createElement('input');
            input.type = 'file';
            input.accept = 'image/*';
            const self = this;
            input.onchange = function(e) {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(event) {
                        const base64 = event.target.result;

                        // Focus editor
                        self.$refs.editor.focus();

                        // Insert image using insertHTML
                        const imgTag = '<img src="' + base64 + '" alt="Imagen diagnóstico" style="max-width: 100%; height: auto; margin: 10px 0; display: block;" />';
                        document.execCommand('insertHTML', false, imgTag);

                        // Update content
                        self.updateContent();
                    };
                    reader.readAsDataURL(file);
                }
            };
            input.click();
        }
    }
}
</script>
