#include <stdio.h>
#include <stdlib.h>
#include <string.h>

int main(void)
{
  char s[110];
  scanf("%s", s);
  int len = strlen(s);
  if (s[0] != '<') {
	puts("No");
	return 0;
  }
  if (s[len - 1] != '>') {
	puts("No");
	return 0;
  }
  for (int i = 1; i < len - 1; i++) {
	if (s[i] != '=') {
		puts("No");
		return 0;
	}
  }
  puts("Yes");
  return 0;
}
