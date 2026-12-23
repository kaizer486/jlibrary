@php
    $reportModalId = 'copyrightReportModal_' . $book->id;
@endphp

<button type="button" onclick="document.getElementById('{{ $reportModalId }}').classList.remove('hidden')"
        class="inline-flex items-center gap-1.5 text-xs text-gray-500 hover:text-red-600 transition">
    <i class="ti ti-flag"></i> Report copyright violation
</button>

<!-- Report Modal -->
<div id="{{ $reportModalId }}" class="hidden fixed inset-0 bg-black/60 z-50 items-center justify-center p-4 overflow-y-auto"
     onclick="if(event.target === this) this.classList.add('hidden')">
    <div class="bg-white rounded-2xl shadow-2xl max-w-lg w-full my-8" onclick="event.stopPropagation()">
        <div class="bg-red-600 text-white px-6 py-4 rounded-t-2xl flex justify-between items-center">
            <h3 class="font-bold flex items-center gap-2">
                <i class="ti ti-flag"></i> Report Copyright Violation
            </h3>
            <button type="button" onclick="document.getElementById('{{ $reportModalId }}').classList.add('hidden')"
                    class="text-white/80 hover:text-white"><i class="ti ti-x text-xl"></i></button>
        </div>

        <form method="POST" action="{{ route('books.report-copyright', $book->id) }}" class="p-6 space-y-4">
            @csrf

            <p class="text-sm text-gray-600">
                If you believe this book violates copyright, please tell us. We review every report.
            </p>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Reason <span class="text-red-500">*</span></label>
                <select name="reason" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500">
                    <option value="">-- Select reason --</option>
                    <option value="copyrighted_content">I own the copyright — uploaded without permission</option>
                    <option value="plagiarism">Plagiarized content</option>
                    <option value="unauthorized_upload">Uploaded without the author's/publisher's permission</option>
                    <option value="impersonation">Impersonates another author or work</option>
                    <option value="other">Other</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Details <span class="text-red-500">*</span></label>
                <textarea name="details" rows="4" required minlength="10" maxlength="2000"
                          placeholder="Describe why you believe this violates copyright (links, evidence, original source, etc.)"
                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500"></textarea>
            </div>

            @guest
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Your email <span class="text-red-500">*</span></label>
                    <input type="email" name="email" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500">
                </div>
            @endguest

            <div class="flex gap-3 justify-end">
                <button type="button" onclick="document.getElementById('{{ $reportModalId }}').classList.add('hidden')"
                        class="px-4 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50">
                    Cancel
                </button>
                <button type="submit"
                        class="px-4 py-2 rounded-lg bg-red-600 text-white hover:bg-red-700 font-semibold">
                    <i class="ti ti-flag"></i> Submit Report
                </button>
            </div>
        </form>
    </div>
</div>